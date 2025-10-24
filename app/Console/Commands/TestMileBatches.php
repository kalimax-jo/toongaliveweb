<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MilesService;
use App\Models\User;

class TestMileBatches extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'miles:test-batches';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test mile batches for demonstration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating test mile batches...');
        
        $milesService = new MilesService();
        $user = User::first();
        
        if (!$user) {
            $this->error('No users found in the system');
            return Command::FAILURE;
        }
        
        try {
            // Create test batches with different scenarios
            $milesService->addMiles($user->id, 500, 'Purchase reward - Order #1001', 'order', 1001);
            $milesService->addMiles($user->id, 300, 'Bonus miles - Welcome gift', 'bonus');
            $milesService->addMiles($user->id, 200, 'Purchase reward - Order #1002', 'order', 1002);
            
            $this->info("✅ Created test mile batches for user: {$user->name}");
            $this->info('   - Batch 1: 500 miles (Purchase reward)');
            $this->info('   - Batch 2: 300 miles (Bonus miles)');
            $this->info('   - Batch 3: 200 miles (Purchase reward)');
            
            // Test FIFO redemption
            $this->info('');
            $this->info('Testing FIFO redemption...');
            $result = $milesService->redeemMiles($user->id, 600, 'Test redemption - Gift card');
            
            if ($result) {
                $this->info('✅ Successfully redeemed 600 miles using FIFO logic');
                $this->info('   Expected: 500 from batch 1 + 100 from batch 2');
            } else {
                $this->error('❌ Failed to redeem miles');
            }
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $this->error('Failed to create test batches: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
