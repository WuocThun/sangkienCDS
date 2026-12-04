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
            ['email' => 'c25@d906.lu88'],
            [
                'name' => 'Quản trị hệ thống',
                'password' => Hash::make('123123123'),
                'role' => 'admin',
                'unit_id' => null,
            ]
        );
    }
}