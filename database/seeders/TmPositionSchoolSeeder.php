<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmPositionSchoolSeeder extends Seeder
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
            ['id' => 1,'code' => 'pesat','created_at' => $now],
            ['id' => 2,'code' => 'penus','created_at' => $now],
        ];

        DB::table('tm_position_schools')->insert($data);
    }
}
