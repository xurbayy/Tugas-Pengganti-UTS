<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data awal: dua akun pengguna, beberapa kategori, buku, dan anggota.
     * Akun contoh ini hanya untuk keperluan tugas, jangan dipakai di produksi.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@perpustakaan.test'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => 'admin123',
                'role' => User::ROLE_ADMIN,
            ],
        );

        User::updateOrCreate(
            ['email' => 'petugas@perpustakaan.test'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => 'petugas123',
                'role' => User::ROLE_PETUGAS,
            ],
        );

        $kategori = [
            ['nama' => 'Fiksi', 'keterangan' => 'Novel dan cerita rekaan'],
            ['nama' => 'Teknologi', 'keterangan' => 'Komputer dan pemrograman'],
            ['nama' => 'Sejarah', 'keterangan' => 'Sejarah Indonesia dan dunia'],
        ];

        foreach ($kategori as $data) {
            Kategori::updateOrCreate(['nama' => $data['nama']], $data);
        }

        $buku = [
            ['kategori' => 'Fiksi', 'judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun' => 2005, 'stok' => 4],
            ['kategori' => 'Fiksi', 'judul' => 'Bumi Manusia', 'pengarang' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun' => 1980, 'stok' => 2],
            ['kategori' => 'Teknologi', 'judul' => 'Belajar Laravel Dasar', 'pengarang' => 'Tim Kampus', 'penerbit' => 'Informatika', 'tahun' => 2024, 'stok' => 5],
            ['kategori' => 'Teknologi', 'judul' => 'Dasar Basis Data', 'pengarang' => 'Rina Wijaya', 'penerbit' => 'Andi', 'tahun' => 2021, 'stok' => 3],
            ['kategori' => 'Sejarah', 'judul' => 'Sejarah Indonesia Modern', 'pengarang' => 'M. C. Ricklefs', 'penerbit' => 'Serambi', 'tahun' => 2008, 'stok' => 1],
        ];

        foreach ($buku as $data) {
            $kategoriId = Kategori::where('nama', $data['kategori'])->value('id');

            Buku::updateOrCreate(
                ['judul' => $data['judul']],
                [
                    'kategori_id' => $kategoriId,
                    'pengarang' => $data['pengarang'],
                    'penerbit' => $data['penerbit'],
                    'tahun' => $data['tahun'],
                    'stok' => $data['stok'],
                ],
            );
        }

        $anggota = [
            ['nama' => 'Andi Saputra', 'email' => 'andi@mail.test', 'telepon' => '081200000001', 'alamat' => 'Jl. Merdeka 1'],
            ['nama' => 'Siti Aminah', 'email' => 'siti@mail.test', 'telepon' => '081200000002', 'alamat' => 'Jl. Melati 2'],
            ['nama' => 'Budi Hartono', 'email' => 'budi@mail.test', 'telepon' => '081200000003', 'alamat' => 'Jl. Kenanga 3'],
        ];

        foreach ($anggota as $data) {
            Anggota::updateOrCreate(['email' => $data['email']], $data);
        }
    }
}
