<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class BackupService
{
    /**
     * Find the full path to a MySQL binary (mysqldump or mysql).
     */
    protected function findMysqlBinary(string $name): string
    {
        // Allow override via .env: MYSQL_BIN_PATH=C:\xampp\mysql\bin
        $envPath = env('MYSQL_BIN_PATH');
        if ($envPath) {
            $full = rtrim($envPath, '/\\') . DIRECTORY_SEPARATOR . $name;
            if (PHP_OS_FAMILY === 'Windows') {
                $full .= '.exe';
            }
            if (file_exists($full)) {
                return $full;
            }
        }

        // Common Windows install locations
        if (PHP_OS_FAMILY === 'Windows') {
            $searchPaths = [
                'C:\\xampp\\mysql\\bin',
                'C:\\wamp64\\bin\\mysql\\mysql8.0.31\\bin',
                'C:\\wamp64\\bin\\mysql\\mysql5.7.36\\bin',
                'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin',
                'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin',
                'C:\\Program Files\\MySQL\\MySQL Server 5.7\\bin',
                'C:\\Program Files (x86)\\MySQL\\MySQL Server 8.0\\bin',
            ];

            foreach ($searchPaths as $dir) {
                $full = $dir . '\\' . $name . '.exe';
                if (file_exists($full)) {
                    return $full;
                }
            }

            // Try dynamic search in common roots
            foreach (['C:\\wamp64\\bin\\mysql', 'C:\\laragon\\bin\\mysql'] as $root) {
                if (is_dir($root)) {
                    $dirs = @scandir($root);
                    if ($dirs) {
                        foreach ($dirs as $sub) {
                            if ($sub === '.' || $sub === '..') continue;
                            $full = $root . '\\' . $sub . '\\bin\\' . $name . '.exe';
                            if (file_exists($full)) {
                                return $full;
                            }
                        }
                    }
                }
            }
        }

        // Fallback: assume it's in PATH
        return $name;
    }
    /**
     * Create a database backup.
     */
    public function createBackup(int $userId, ?string $notes = null): Backup
    {
        $fileName = 'backup-' . date('Y-m-d-His') . '.sql';
        $storagePath = 'backups/' . $fileName;
        $fullPath = storage_path('app/' . $storagePath);

        // Ensure the backups directory exists
        if (!is_dir(storage_path('app/backups'))) {
            mkdir(storage_path('app/backups'), 0755, true);
        }

        try {
            // Get database credentials from config (never hardcoded)
            $dbHost = config('database.connections.mysql.host');
            $dbPort = config('database.connections.mysql.port');
            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username');
            $dbPass = config('database.connections.mysql.password');

            // Build mysqldump command with full path
            $mysqldump = $this->findMysqlBinary('mysqldump');
            $command = sprintf(
                '%s --host=%s --port=%s --user=%s %s %s > %s 2>&1',
                escapeshellarg($mysqldump),
                escapeshellarg($dbHost),
                escapeshellarg($dbPort),
                escapeshellarg($dbUser),
                $dbPass ? '--password=' . escapeshellarg($dbPass) : '',
                escapeshellarg($dbName),
                escapeshellarg($fullPath)
            );

            // Execute the dump
            $output = [];
            $returnCode = 0;
            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                throw new Exception('mysqldump failed with code ' . $returnCode . ': ' . implode("\n", $output));
            }

            // Verify file was created and has content
            if (!file_exists($fullPath) || filesize($fullPath) === 0) {
                throw new Exception('Backup file was not created or is empty.');
            }

            $fileSize = filesize($fullPath);

            // Record backup in database
            $backup = Backup::create([
                'file_name' => $fileName,
                'file_path' => $storagePath,
                'file_size' => $fileSize,
                'created_by' => $userId,
                'status' => 'success',
                'notes' => $notes,
            ]);

            Log::info("Database backup created successfully: {$fileName} ({$fileSize} bytes)");

            return $backup;

        } catch (Exception $e) {
            // Clean up partial file if it exists
            if (file_exists($fullPath)) {
                @unlink($fullPath);
            }

            // Record failed backup
            $backup = Backup::create([
                'file_name' => $fileName,
                'file_path' => $storagePath,
                'file_size' => 0,
                'created_by' => $userId,
                'status' => 'failed',
                'notes' => 'Error: ' . $e->getMessage(),
            ]);

            Log::error("Database backup failed: {$e->getMessage()}");

            return $backup;
        }
    }

    /**
     * Restore database from a backup file.
     */
    public function restoreBackup(Backup $backup): bool
    {
        $fullPath = storage_path('app/' . $backup->file_path);

        if (!file_exists($fullPath)) {
            throw new Exception('Backup file not found: ' . $backup->file_name);
        }

        // Get database credentials from config
        $dbHost = config('database.connections.mysql.host');
        $dbPort = config('database.connections.mysql.port');
        $dbName = config('database.connections.mysql.database');
        $dbUser = config('database.connections.mysql.username');
        $dbPass = config('database.connections.mysql.password');

        // Build mysql import command with full path
        $mysql = $this->findMysqlBinary('mysql');
        $command = sprintf(
            '%s --host=%s --port=%s --user=%s %s %s < %s 2>&1',
            escapeshellarg($mysql),
            escapeshellarg($dbHost),
            escapeshellarg($dbPort),
            escapeshellarg($dbUser),
            $dbPass ? '--password=' . escapeshellarg($dbPass) : '',
            escapeshellarg($dbName),
            escapeshellarg($fullPath)
        );

        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);

        if ($returnCode !== 0) {
            $error = implode("\n", $output);
            Log::error("Database restore failed: {$error}");
            throw new Exception('Database restore failed: ' . $error);
        }

        Log::info("Database restored successfully from: {$backup->file_name}");

        return true;
    }

    /**
     * Delete a backup file and its database record.
     */
    public function deleteBackup(Backup $backup): bool
    {
        $fullPath = storage_path('app/' . $backup->file_path);

        // Delete the file if it exists
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }

        // Delete the database record
        $backup->delete();

        Log::info("Backup deleted: {$backup->file_name}");

        return true;
    }

    /**
     * Clean old backups — keep only the last 7 successful backups.
     */
    public function cleanOldBackups(): int
    {
        $deleted = 0;

        // Get all successful backups ordered by newest first, skip the first 7
        $oldBackups = Backup::where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->skip(7)
            ->take(100)
            ->get();

        foreach ($oldBackups as $backup) {
            $this->deleteBackup($backup);
            $deleted++;
        }

        if ($deleted > 0) {
            Log::info("Cleaned {$deleted} old backup(s). Retained last 7.");
        }

        return $deleted;
    }
}
