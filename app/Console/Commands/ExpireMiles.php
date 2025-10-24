<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MilesService;

class ExpireMiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'miles:expire {--user-id= : Expire miles for specific user only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire miles that have reached their expiration date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting miles expiration process...');
        
        $milesService = new MilesService();
        $userId = $this->option('user-id');
        
        try {
            $result = $milesService->expireMiles($userId);
            
            $this->info('Miles expiration completed successfully!');
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Expired Batches', $result['expired_batches']],
                    ['Total Expired Miles', number_format($result['total_expired_miles'], 2)],
                    ['Users Affected', $result['users_affected']]
                ]
            );
            
            if ($result['expired_batches'] > 0) {
                $this->warn("⚠️  {$result['expired_batches']} mile batches have been expired.");
                $this->warn("💸 Total of {$result['total_expired_miles']} miles expired across {$result['users_affected']} users.");
            } else {
                $this->info('✅ No miles were expired - all batches are still valid.');
            }
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('Failed to expire miles: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
