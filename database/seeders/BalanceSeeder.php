<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id_user' => 1,'saldo' => 0,'user' => 'system','created_at' => now()],
            ['id_user' => 2,'saldo' => 100000,'user' => 'system','created_at' => now()],
        ];

        DB::table('balances')->insert($data);
    }
}
