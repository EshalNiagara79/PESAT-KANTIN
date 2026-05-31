<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BalanceDistributionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['dept_it' => 0,'cooperative' => 0,'user' => 'system','created_at' => now()],
        ];

        DB::table('balance_apps')->insert($data);
    }
}
