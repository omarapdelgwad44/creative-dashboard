<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default super admin user
        $user = User::firstOrCreate(
            ['email' => 'admin@creativedash.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $user->assignRole('super_admin');

        $this->command->info('✅ Default admin user created successfully!');
        $this->command->info('📧 Email: admin@creativedash.com');
        $this->command->info('🔑 Password: password');
    }
}
