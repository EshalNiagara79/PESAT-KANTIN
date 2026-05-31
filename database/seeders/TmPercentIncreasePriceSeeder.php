<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmPercentIncreasePriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['active' => 'Y','price' => 19999,'percent_more_than' => 20,'percent_less_than' => 10,'created_at' => now()],
        ];

        DB::table('tm_percent_increase_prices')->insert($data);
    }
}
