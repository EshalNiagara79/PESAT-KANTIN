<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmCanteenCostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['cost' => 750000,'created_at' => now()],
        ];

        DB::table('tm_canteen_costs')->insert($data);
    }
}
