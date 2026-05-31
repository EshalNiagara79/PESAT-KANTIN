<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmRolePositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['id' => 1,'code' => 'X.IPA-1','name' => 'X IPA 1','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 2,'code' => 'X.IPA-2','name' => 'X IPA 2','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 3,'code' => 'X.IPA-3','name' => 'X IPA 3','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 4,'code' => 'X.IPA-4','name' => 'X IPA 4','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 5,'code' => 'X.IPA-5','name' => 'X IPA 5','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 6,'code' => 'X.IPS-1','name' => 'X IPS 1','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 7,'code' => 'X.IPS-2','name' => 'X IPS 2','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 8,'code' => 'X.IPS-3','name' => 'X IPS 3','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 9,'code' => 'X.P.A-1','name' => 'X Pioneer','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 10,'code' => 'X.U.A-1','name' => 'X IPA Unggulan 1','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 11,'code' => 'X.U.A-2','name' => 'X IPA Unggulan 2','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 12,'code' => 'X.U.A-3','name' => 'X IPA Unggulan 3','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 13,'code' => 'X.U.A-4','name' => 'X IPA Unggulan 4','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 14,'code' => 'X.U.A-5','name' => 'X IPA Unggulan 5','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 15,'code' => 'X.U.A-6','name' => 'X IPA Unggulan 6','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 16,'code' => 'X.U.S-1','name' => 'X IPS Unggulan 1','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 17,'code' => 'X.U.S-2','name' => 'X IPS Unggulan 2','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 18,'code' => 'X.U.S-3','name' => 'X IPS Unggulan 3','level' => '1','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 19,'code' => 'XI.IPA-1','name' => 'XI IPA 1','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 20,'code' => 'XI.IPA-2','name' => 'XI IPA 2','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 21,'code' => 'XI.IPA-3','name' => 'XI IPA 3','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 22,'code' => 'XI.IPA-4','name' => 'XI IPA 4','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 23,'code' => 'XI.IPA-5','name' => 'XI IPA 5','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 24,'code' => 'XI.IPS-1','name' => 'XI IPS 1','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 25,'code' => 'XI.IPS-2','name' => 'XI IPS 2','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 26,'code' => 'XI.IPS-3','name' => 'XI IPS 3','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 27,'code' => 'XI.IPS-4','name' => 'XI IPS 4','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 28,'code' => 'XI.P.A-1','name' => 'XI Pioneer','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 29,'code' => 'XI.U.A-1','name' => 'XI IPA Unggulan 1','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 30,'code' => 'XI.U.A-2','name' => 'XI IPA Unggulan 2','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 31,'code' => 'XI.U.A-3','name' => 'XI IPA Unggulan 3','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 32,'code' => 'XI.U.A-4','name' => 'XI IPA Unggulan 4','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 33,'code' => 'XI.U.A-5','name' => 'XI IPA Unggulan 5','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 34,'code' => 'XI.U.S-1','name' => 'XI IPS Unggulan 1','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 35,'code' => 'XI.U.S-2','name' => 'XI IPS Unggulan 2','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 36,'code' => 'XI.U.S-3','name' => 'XI IPS Unggulan 3','level' => '2','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 37,'code' => 'XII.IPA-1','name' => 'XII IPA 1','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 38,'code' => 'XII.IPA-2','name' => 'XII IPA 2','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 39,'code' => 'XII.IPA-3','name' => 'XII IPA 3','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 40,'code' => 'XII.IPA-4','name' => 'XII IPA 4','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 41,'code' => 'XII.IPA-5','name' => 'XII IPA 5','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 42,'code' => 'XII.IPS-1','name' => 'XII IPS 1','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 43,'code' => 'XII.IPS-2','name' => 'XII IPS 2','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 44,'code' => 'XII.IPS-3','name' => 'XII IPS 3','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 45,'code' => 'XII.U.A-1','name' => 'XII IPA Unggulan 1','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 46,'code' => 'XII.U.A-2','name' => 'XII IPA Unggulan 2','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 47,'code' => 'XII.U.A-3','name' => 'XII IPA Unggulan 3','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 48,'code' => 'XII.U.A-4','name' => 'XII IPA Unggulan 4','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 49,'code' => 'XII.U.A-5','name' => 'XII IPA Unggulan 5','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 50,'code' => 'XII.U.A-6','name' => 'XII IPA Unggulan 6','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 51,'code' => 'XII.U.A-7','name' => 'XII IPA Unggulan 7','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 52,'code' => 'XII.U.A-8','name' => 'XII IPA Unggulan 8','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 53,'code' => 'XII.U.S-1','name' => 'XII IPS Unggulan 1','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 54,'code' => 'XII.U.S-2','name' => 'XII IPS Unggulan 2','level' => '3','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 55,'code' => 'GR','name' => 'Guru','level' => 'guru','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 56,'code' => 'PP','name' => 'Unsur Pimpinan','level' => 'unpim','school' => 'pesat','active' => 'Y','created_at' => now()],
            ['id' => 57,'code' => 'tamu','name' => 'Tamu','level' => 'tamu','school' => 'pesat','active' => 'Y','created_at' => now()],
        ];

        DB::table('tm_role_positions')->insert($data);
    }
}
