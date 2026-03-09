<?php

namespace App\Console\Commands;

use App\Services\LowStockService;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'inventory:check-low-stock';

    /**
     * The console command description.
     */
    protected $description = 'Scan all inventory items and update stock statuses';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Scanning inventory for low stock items...');

        $service = new LowStockService();
        $result = $service->scanAllInventory();

        $this->info("Scan complete:");
        $this->line("  Total items scanned: {$result['total_scanned']}");
        $this->line("  Statuses updated: {$result['statuses_updated']}");
        $this->line("  Low stock items: {$result['low_stock']}");
        $this->line("  Critical items: {$result['critical']}");

        if ($result['critical'] > 0) {
            $this->warn("⚠ There are {$result['critical']} critical stock items that need immediate attention!");
        }

        return self::SUCCESS;
    }
}
