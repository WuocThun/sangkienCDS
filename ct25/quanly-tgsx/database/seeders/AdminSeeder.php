<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'b1c25@d906.lu88'],
            [
                'name' => 'Trung đội 1',
                'password' => Hash::make('123123123'),
                'role' => 'user',
                'unit_id' => null,
            ]
        );
    }
}