<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id' => 1,'name' => 'Makanan','created_at' => now()],
            ['id' => 2,'name' => 'Minuman','created_at' => now()],
        ];

        DB::table('menu_types')->insert($data);
    }
}
