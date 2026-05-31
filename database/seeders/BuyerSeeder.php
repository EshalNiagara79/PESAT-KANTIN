<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuyerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id_user' => 2,'rfid' => '0012159518','role' => 1,'id_role_position' => 55,'hp' => '081284420481','user' => 'system','created_at' => now()],
        ];

        DB::table('buyers')->insert($data);
    }
}
