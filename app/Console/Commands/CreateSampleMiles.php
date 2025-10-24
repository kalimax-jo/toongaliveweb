<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserMiles;
use App\Models\MilesTransaction;

class CreateSampleMiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rewards:sample-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create sample miles data for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating sample miles data...');

        $users = User::take(5)->get();
        
        foreach ($users as $user) {
            $totalMiles = rand(500, 5000);
            $usedMiles = rand(0, $totalMiles * 0.3);
            $availableMiles = $totalMiles - $usedMiles;
            $expiredMiles = rand(0, 200);

            $userMiles = UserMiles::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'total_miles' => $totalMiles,
                    'available_miles' => $availableMiles,
                    'used_miles' => $usedMiles,
                    'expired_miles' => $expiredMiles
                ]
            );

            // Create some sample transactions
            for ($i = 0; $i < rand(3, 8); $i++) {
                $amount = rand(50, 500);
                $type = rand(0, 1) ? 'earned' : 'redeemed';
                MilesTransaction::create([
                    'user_id' => $user->id,
                    'type' => $type,
                    'amount' => $type === 'redeemed' ? -$amount : $amount,
                    'balance_after' => $availableMiles,
                    'description' => $type === 'earned' ? 'Purchase reward' : 'Miles redemption',
                    'reference_type' => 'manual',
                    'created_at' => now()->subDays(rand(1, 30))
                ]);
            }

            $this->info("Created miles for user: {$user->name} - {$userMiles->total_miles} total miles");
        }

        $this->info('Sample miles data created successfully!');
        return 0;
    }
}
