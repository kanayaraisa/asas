<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Kasir
        User::create([
            'name'     => 'Admin Laundry',
            'email'    => 'admin@laundry.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir Laundry',
            'email'    => 'kasir@laundry.com',
            'password' => Hash::make('password'),
            'role'     => 'kasir',
        ]);

        // 2. Data Jenis Layanan
        $reguler = Layanan::create([
            'nama_layanan'   => 'Reguler',
            'harga_per_kg'   => 7000,
            'estimasi_waktu' => '3-4 hari',
        ]);

        $ekspres = Layanan::create([
            'nama_layanan'   => 'Ekspres',
            'harga_per_kg'   => 12000,
            'estimasi_waktu' => '1-2 hari',
        ]);

        $superkilat = Layanan::create([
            'nama_layanan'   => 'Superkilat',
            'harga_per_kg'   => 25000,
            'estimasi_waktu' => '5 jam selesai',
        ]);

        // 3. Contoh Transaksi (berelasi dengan Layanan)
        Transaksi::create([
            'layanan_id'        => $reguler->id,
            'nama_pelanggan'    => 'Budi Santoso',
            'no_hp'             => '081234567890',
            'berat_kg'          => 4,
            'total_harga'       => 4 * $reguler->harga_per_kg,
            'status_pengerjaan' => 'Proses',
        ]);

        Transaksi::create([
            'layanan_id'        => $ekspres->id,
            'nama_pelanggan'    => 'Siti Aminah',
            'no_hp'             => '085678901234',
            'berat_kg'          => 3,
            'total_harga'       => 3 * $ekspres->harga_per_kg,
            'status_pengerjaan' => 'Selesai',
        ]);

        Transaksi::create([
            'layanan_id'        => $superkilat->id,
            'nama_pelanggan'    => 'Rizky Pratama',
            'no_hp'             => '082198765432',
            'berat_kg'          => 2,
            'total_harga'       => 2 * $superkilat->harga_per_kg,
            'status_pengerjaan' => 'Proses',
        ]);
    }
}