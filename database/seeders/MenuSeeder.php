<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id_seller' => 1,'name' => 'Somay','id_menu_type' => 1,'price' => 5000,'image' => '1.jpg','created_at' => now()],
            ['id_seller' => 1,'name' => 'Ketoprak','id_menu_type' => 1,'price' => 10000,'image' => '2.jpg','created_at' => now()],
            ['id_seller' => 1,'name' => 'Jus Jeruk','id_menu_type' => 2,'price' => 3000,'image' => '3.jpg','created_at' => now()],
        ];

        DB::table('menus')->insert($data);
    }
}
