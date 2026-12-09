<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kos;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pemilik Kost
        $pemilik = User::create([
            'name' => 'Gibran Pemilik',
            'email' => 'pemilik@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pemilik',
        ]);

        // 2. Akun Mahasiswa
        User::create([
            'name' => 'Putri Novia',
            'email' => 'mahasiswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        // 3. Akun Admin
        User::create([
            'name' => 'Admin KostMAPS',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 4. Data Kos Sampel (Dekat Unsulbar, Majene)
        Kos::create([
            'user_id' => $pemilik->id,
            'nama_kos' => 'Kost Melati Residence',
            'tarif_sewa' => 850000,
            'tipe_kos' => 'putri',
            'latitude' => '-3.5430',
            'longitude' => '118.9740',
            'deskripsi' => 'Kost nyaman 5 menit dari kampus Unsulbar Padang-Padang. Lingkungan tenang dan aman.',
            'aturan_kos' => 'Jam tenang pukul 22.00 WITA · Tamu wajib lapor',
            'status_kamar' => 'Tersedia',
            'status_verifikasi' => 'Approved',
        ]);

        Kos::create([
            'user_id' => $pemilik->id,
            'nama_kos' => 'Kost Amanah Putri',
            'tarif_sewa' => 1000000,
            'tipe_kos' => 'putri',
            'latitude' => '-3.5410',
            'longitude' => '118.9710',
            'deskripsi' => 'Kamar mandi dalam, gratis Wi-Fi 24 jam, dekat fasilitas umum Lembang.',
            'aturan_kos' => 'Dilarang membawa hewan peliharaan',
            'status_kamar' => 'Tersedia',
            'status_verifikasi' => 'Approved',
        ]);

        Kos::create([
            'user_id' => $pemilik->id,
            'nama_kos' => 'Kost Graha Mahasiswa',
            'tarif_sewa' => 750000,
            'tipe_kos' => 'putra',
            'latitude' => '-3.5460',
            'longitude' => '118.9760',
            'deskripsi' => 'Khusus mahasiswa Unsulbar, area parkir luas dan fasilitas tempat belajar.',
            'aturan_kos' => 'Jam bertamu maksimal jam 23.00 WITA',
            'status_kamar' => 'Tersedia',
            'status_verifikasi' => 'Pending',
        ]);
    }
}