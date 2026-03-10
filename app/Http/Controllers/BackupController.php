<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Exception;

class BackupController extends Controller
{
    protected BackupService $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    /**
     * Display a listing of all backups.
     */
    public function index()
    {
        $backups = Backup::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalBackups = Backup::count();
        $successfulBackups = Backup::where('status', 'success')->count();
        $lastBackup = Backup::where('status', 'success')->latest()->first();
        $totalSize = Backup::where('status', 'success')->sum('file_size');

        return view('backups.index', compact(
            'backups',
            'totalBackups',
            'successfulBackups',
            'lastBackup',
            'totalSize'
        ));
    }

    /**
     * Create a manual backup.
     */
    public function createBackup(Request $request)
    {
        try {
            $backup = $this->backupService->createBackup(
                auth()->id(),
                'Manual backup by ' . auth()->user()->name
            );

            if ($backup->isSuccessful()) {
                // Run cleanup after successful backup
                $this->backupService->cleanOldBackups();

                return redirect()->route('admin.backups.index')
                    ->with('success', "Backup created successfully: {$backup->file_name} ({$backup->formatted_size})");
            } else {
                return redirect()->route('admin.backups.index')
                    ->with('error', "Backup failed: {$backup->notes}");
            }
        } catch (Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup failed: ' . $e->getMessage());
        }
    }

    /**
     * Download a backup file.
     */
    public function download(Backup $backup)
    {
        $fullPath = storage_path('app/' . $backup->file_path);

        if (!file_exists($fullPath)) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Backup file not found on disk.');
        }

        return response()->download($fullPath, $backup->file_name);
    }

    /**
     * Restore database from a backup.
     */
    public function restore(Request $request, Backup $backup)
    {
        if (!$backup->isSuccessful()) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Cannot restore from a failed backup.');
        }

        try {
            $this->backupService->restoreBackup($backup);

            return redirect()->route('admin.backups.index')
                ->with('success', "Database restored successfully from: {$backup->file_name}");
        } catch (Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Restore failed: ' . $e->getMessage());
        }
    }

    /**
     * Delete a backup file and record.
     */
    public function destroy(Backup $backup)
    {
        try {
            $fileName = $backup->file_name;
            $this->backupService->deleteBackup($backup);

            return redirect()->route('admin.backups.index')
                ->with('success', "Backup deleted: {$fileName}");
        } catch (Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Delete failed: ' . $e->getMessage());
        }
    }
}
