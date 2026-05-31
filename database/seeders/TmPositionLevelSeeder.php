<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmPositionLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = now();
        $data = [
            ['id' => 1,'code' => '1','created_at' => $now],
            ['id' => 2,'code' => '2','created_at' => $now],
            ['id' => 3,'code' => '3','created_at' => $now],
            ['id' => 4,'code' => 'guru','created_at' => $now],
            ['id' => 5,'code' => 'karyawan','created_at' => $now],
            ['id' => 6,'code' => 'unpim','created_at' => $now],
            ['id' => 7,'code' => 'tamu','created_at' => $now],
        ];

        DB::table('tm_position_levels')->insert($data);
    }
}
