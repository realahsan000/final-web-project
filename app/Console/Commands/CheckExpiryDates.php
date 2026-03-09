<?php

namespace App\Console\Commands;

use App\Services\ExpiryAlertService;
use Illuminate\Console\Command;

class CheckExpiryDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-expiry-dates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan all reagent batches and recalculate their expiry statuses automatically.';

    /**
     * Execute the console command.
     */
    public function handle(ExpiryAlertService $expiryService)
    {
        $this->info('Starting automated expiry date check...');

        $results = $expiryService->scanAllExpiries();

        $this->info("Total batches scanned: {$results['total_scanned']}");
        $this->info("Batches with updated status: {$results['total_updated']}");

        $this->info('Automated expiry date check completed.');

        return Command::SUCCESS;
    }
}
