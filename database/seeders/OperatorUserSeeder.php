<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OperatorUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'operator@siperon.id'],
            [
                'name' => 'Rizky Pratama',
                'username' => 'operator_siperon',
                'password' => Hash::make('Operator12345!'),
                'role' => 'operator',
                'status' => 'aktif',
            ]
        );
    }
}