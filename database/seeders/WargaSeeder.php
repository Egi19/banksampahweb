<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Warga;
use App\Models\Saldo;
use Faker\Factory as Faker;

class WargaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $today = date('Ymd');
        $prefix = "WRG$today";
        // Cari angka terbesar dari seluruh warga_id yang sudah ada
        $lastWarga = Warga::where('warga_id', 'like', 'WRG%')
            ->orderByRaw('CAST(SUBSTRING(warga_id, 4) AS UNSIGNED) DESC')->first();
        $lastNumber = $lastWarga ? (int)substr($lastWarga->warga_id, 3) : 0;
        for ($i = 0; $i < 20; $i++) {
            $nextNumber = str_pad($lastNumber + $i + 1, 3, '0', STR_PAD_LEFT);
            $warga_id = 'WRG' . $nextNumber;
            $saldo_id = 'SLD' . $nextNumber;
            $no_registrasi = $prefix . $nextNumber;
            $nama = $faker->firstName . ' ' . $faker->lastName;
            $no_hp = '08' . $faker->numerify('##########');
            $warga = Warga::create([
                'warga_id' => $warga_id,
                'no_registrasi' => $no_registrasi,
                'nik' => $faker->numerify('################'),
                'nama_lengkap' => $nama,
                'jenis_kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
                'tempat_lahir' => $faker->city,
                'tanggal_lahir' => $faker->date('Y-m-d', '2000-01-01'),
                'no_hp' => $no_hp,
                'email' => $faker->unique()->safeEmail,
                'alamat_lengkap' => 'Kp. Jati Parung',
                'foto' => 'default.jpg',
            ]);

            Saldo::create([
                'saldo_id' => $saldo_id,
                'warga_id' => $warga_id,
                'saldo' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
