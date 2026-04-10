<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Siswa users
        $siswa1 = User::create([
            'name' => 'Fauzi Kusumah',
            'username' => 'siswa1',
            'email' => 'fauzi@perpustakaan.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        $siswa2 = User::create([
            'name' => 'Budi Santoso',
            'username' => 'siswa2',
            'email' => 'budi@perpustakaan.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        $siswa3 = User::create([
            'name' => 'Siti Nurhaliza',
            'username' => 'siswa3',
            'email' => 'siti@perpustakaan.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        $siswa4 = User::create([
            'name' => 'Ahmad Dahlan',
            'username' => 'siswa4',
            'email' => 'ahmad@perpustakaan.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);

        // Anggota
        Anggota::create(['nomor_anggota' => 'ANG-001', 'user_id' => $siswa1->id, 'nama' => 'Fauzi Kusumah', 'nis' => '12345', 'kelas' => '12 RPL 2', 'status' => 'aktif']);
        Anggota::create(['nomor_anggota' => 'ANG-002', 'user_id' => $siswa2->id, 'nama' => 'Budi Santoso', 'nis' => '12346', 'kelas' => '12 RPL 1', 'status' => 'aktif']);
        Anggota::create(['nomor_anggota' => 'ANG-003', 'user_id' => $siswa3->id, 'nama' => 'Siti Nurhaliza', 'nis' => '12347', 'kelas' => '11 RPL 1', 'status' => 'aktif']);
        Anggota::create(['nomor_anggota' => 'ANG-004', 'user_id' => $siswa4->id, 'nama' => 'Ahmad Dahlan', 'nis' => '12348', 'kelas' => '11 RPL 2', 'status' => 'non-aktif']);

        // Buku
        $books = [
            ['nomor_buku' => 'BK-001', 'judul_buku' => 'Pemrograman Web dengan PHP', 'pengarang' => 'Abdul Kadir', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2022, 'jenis_buku' => 'Teknologi', 'stok' => 5],
            ['nomor_buku' => 'BK-002', 'judul_buku' => 'Basis Data', 'pengarang' => 'Fathansyah', 'penerbit' => 'Informatika', 'tahun_terbit' => 2021, 'jenis_buku' => 'Teknologi', 'stok' => 3],
            ['nomor_buku' => 'BK-003', 'judul_buku' => 'Algoritma dan Pemrograman', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun_terbit' => 2020, 'jenis_buku' => 'Teknologi', 'stok' => 7],
            ['nomor_buku' => 'BK-004', 'judul_buku' => 'Fisika Dasar', 'pengarang' => 'Halliday', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2019, 'jenis_buku' => 'Sains', 'stok' => 4],
            ['nomor_buku' => 'BK-005', 'judul_buku' => 'Matematika Diskrit', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika', 'tahun_terbit' => 2023, 'jenis_buku' => 'Sains', 'stok' => 6],
            ['nomor_buku' => 'BK-006', 'judul_buku' => 'Sejarah Indonesia', 'pengarang' => 'M.C. Ricklefs', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2018, 'jenis_buku' => 'Sejarah', 'stok' => 2],
        ];

        foreach ($books as $book) {
            Buku::create($book);
        }
    }
}
