<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id' => 1,'name' => 'Aga Yanu','role' => '1','username' => 'kantinaga','password' => Hash::make('123456'),'created_at' => now()],
            ['id' => 2,'name' => 'Aga Yanu','role' => '0','username' => 'agayanu','password' => Hash::make('123456'),'created_at' => now()],
            ['id' => 3,'name' => 'Operator','role' => '2','username' => 'operator','password' => Hash::make('123456'),'created_at' => now()],
            ['id' => 4,'name' => 'Admin','role' => '3','username' => 'admin','password' => Hash::make('123456'),'created_at' => now()],
            ['id' => 5,'name' => 'Topup','role' => '4','username' => 'topup','password' => Hash::make('123456'),'created_at' => now()],
            ['id' => 6,'name' => 'Bendahara','role' => '5','username' => 'bendahara','password' => Hash::make('123456'),'created_at' => now()],
            ['id' => 7,'name' => 'Kopasus IT','role' => '6','username' => 'kopasus','password' => Hash::make('123456'),'created_at' => now()],
        ];

        DB::table('users')->insert($data);
    }
}
