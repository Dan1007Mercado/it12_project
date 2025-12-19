<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create master admin
        User::createMasterAdmin();
        
        // Create sample users for testing
        User::firstOrCreate(
            ['email' => 'delivery@water.com'],
            [
                'name' => 'Delivery Person',
                'password' => bcrypt('delivery123'),
                'role' => 'delivery',
                'is_active' => true,
            ]
        );
        
        User::firstOrCreate(
            ['email' => 'helper@water.com'],
            [
                'name' => 'Water Helper',
                'password' => bcrypt('helper123'),
                'role' => 'helper',
                'is_active' => true,
            ]
        );
        
        $this->command->info('Admin users created successfully!');
        $this->command->info('Master Admin: admin@gmail.com / admin123');
        $this->command->info('Delivery: delivery@water.com / delivery123');
        $this->command->info('Helper: helper@water.com / helper123');
    }
}