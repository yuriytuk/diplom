<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('admin'),
                'phone' => null,
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
        
        $this->command->info('admin user created successfully!');
        $this->command->info('Email: admin@example.com');
        $this->command->info('Password: admin');
    }
}