<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    User::create([
        'name' => 'Belo',
        'role' => 'receptionist',
        'email' => 'belo@example.com',
        'password' => Hash::make('reception123'),
    ]);

    User::create([
        'name' => 'Dentist',
        'role' => 'dentist',
        'email' => 'dentist@example.com',
        'password' => Hash::make('dentist123'),
    ]);

    }
}
