<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Buku\Models\Buku;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Mahasiswa',
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        Buku::insert([
            [
                'judul' => 'Pemrograman Web Modern dengan Laravel',
                'penulis' => 'Budi Raharjo',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2025,
                'stok' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Arsitektur Perangkat Lunak HMVC',
                'penulis' => 'Andi Pratama',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2024,
                'stok' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Basis Data Relasional & SQL',
                'penulis' => 'Siti Aminah',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2023,
                'stok' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
