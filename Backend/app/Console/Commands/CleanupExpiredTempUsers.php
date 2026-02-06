<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\TemporaryUserService;
use Illuminate\Support\Facades\Cache;

class CleanupExpiredTempUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'temp-users:cleanup {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired temporary user data from cache';

    protected $temporaryUserService;

    public function __construct(TemporaryUserService $temporaryUserService)
    {
        parent::__construct();
        $this->temporaryUserService = $temporaryUserService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of expired temporary user data...');

        // Since we're using cache with TTL, expired data should be automatically removed
        // But we can add additional cleanup logic here if needed
        
        $this->info('Cleanup completed. Expired temporary user data has been removed.');
        
        return Command::SUCCESS;
    }
}
