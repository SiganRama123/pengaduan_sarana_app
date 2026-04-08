<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user admin
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Buat user siswa contoh
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@siswa.com',
            'password' => bcrypt('password'),
            'role' => 'siswa'
        ]);

        // Buat kategori
        $kategoris = [
            ['nama' => 'Sarana Prasarana', 'deskripsi' => 'Kerusakan gedung, ruang kelas, dll'],
            ['nama' => 'Perpustakaan', 'deskripsi' => 'Koleksi buku, fasilitas baca'],
            ['nama' => 'Laboratorium', 'deskripsi' => 'Alat praktikum, komputer lab'],
            ['nama' => 'Fasilitas Olahraga', 'deskripsi' => 'Lapangan, peralatan olahraga'],
            ['nama' => 'Kebersihan', 'deskripsi' => 'Sampah, sanitasi, lingkungan'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}
