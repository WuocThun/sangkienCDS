<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['code' => 'C25', 'name' => 'Đại đội 25'],
            ['code' => 'B1', 'name' => 'Bộ phận 1'],
            ['code' => 'B2', 'name' => 'Bộ phận 2'],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(
                ['code' => $unit['code']],
                $unit
            );
        }
    }
}