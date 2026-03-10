<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupRun extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'backup:run';

    /**
     * The console command description.
     */
    protected $description = 'Create a database backup and clean old backups';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting database backup...');

        $service = new BackupService();

        // Use the first admin user for automated backups
        $admin = User::whereHas('role', function ($q) {
            $q->where('name', 'Admin');
        })->first();

        if (!$admin) {
            $this->error('No admin user found. Cannot create automated backup.');
            return self::FAILURE;
        }

        $backup = $service->createBackup($admin->id, 'Automated scheduled backup');

        if ($backup->isSuccessful()) {
            $this->info("✓ Backup created successfully: {$backup->file_name}");
            $this->line("  File size: {$backup->formatted_size}");

            // Clean old backups (retain last 7)
            $cleaned = $service->cleanOldBackups();
            if ($cleaned > 0) {
                $this->info("✓ Cleaned {$cleaned} old backup(s). Retained last 7.");
            }

            return self::SUCCESS;
        } else {
            $this->error("✗ Backup failed: {$backup->notes}");
            return self::FAILURE;
        }
    }
}
