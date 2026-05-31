<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmTopupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['topup' => 5000,'price' => 6000,'profit' => 1000,'user' => 'system','created_at' => now()],
            ['topup' => 10000,'price' => 11000,'profit' => 1000,'user' => 'system','created_at' => now()],
            ['topup' => 15000,'price' => 16000,'profit' => 1000,'user' => 'system','created_at' => now()],
            ['topup' => 20000,'price' => 21000,'profit' => 1000,'user' => 'system','created_at' => now()],
            ['topup' => 25000,'price' => 26000,'profit' => 1000,'user' => 'system','created_at' => now()],
            ['topup' => 50000,'price' => 51000,'profit' => 1000,'user' => 'system','created_at' => now()],
            ['topup' => 100000,'price' => 101000,'profit' => 1000,'user' => 'system','created_at' => now()],
        ];

        DB::table('tm_topups')->insert($data);
    }
}
