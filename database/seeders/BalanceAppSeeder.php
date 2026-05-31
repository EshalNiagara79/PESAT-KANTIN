<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BalanceAppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['saldo' => 0,'user' => 'system','created_at' => now()],
        ];

        DB::table('balance_apps')->insert($data);
    }
}
