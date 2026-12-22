<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@siperon.local'],
            [
                'name' => 'Bu Rina',
                'username' => 'admin_siperon',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );
    }
}