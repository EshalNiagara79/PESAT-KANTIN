<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmPercentDistributionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['percent_dept_it' => 50,'percent_cooperative' => 50,'created_at' => now()],
        ];

        DB::table('tm_percent_distributions')->insert($data);
    }
}
