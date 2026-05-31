<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id' => 1,'id_user' => 1,'canteen' => 'Kantin AGA','hp' => '081284420481','user' => 'system','created_at' => now()],
        ];

        DB::table('sellers')->insert($data);
    }
}
