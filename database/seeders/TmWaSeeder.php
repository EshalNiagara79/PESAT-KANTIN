<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TmWaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['order' => 'Terimakasih sudah jajan disini.

Kantin: %kantin%
Total Pembayaran: %bayar%
Saldo Sebelumnya: %saldo-sebelumnya%
Saldo Saat Ini: %saldo%',
                'cost' => 'Hai, *%nama%*.
Terimakasih telah membayar Tagihan Kantin. Berikut detail yang dibayarkan:

Kantin: %kantin%
Tagihan: %tagihan%
Bulan: %bulan%
Metode: %metode%

Koperasi Bina Sejahtera',
                'cost_oto' => 'Hai, *%nama%*.
Segera bayarkan tagihan yang telah dibuat pada *%tanggal%*. Berikut detail yang harus Anda bayarkan:

Kantin: %kantin%
Tagihan: %tagihan%
Bulan: %bulan%

Koperasi Bina Sejahtera',
                'canteen' => 'Hai, *%nama%*.
Selamat bergabung di Kantin Pesat. Berikut detail akun Anda:

Nama Kantin: %kantin%
Alamat Web: %url%
Username: %username%
Password: %password%

Koperasi Bina Sejahtera','created_at' => now()],
        ];

        DB::table('tm_was')->insert($data);
    }
}
