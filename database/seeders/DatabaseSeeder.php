<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Awal Dosen
        DB::table('dosens')->insertOrIgnore([
            ['nidn' => '0412087501', 'nama' => 'Dr. Ir. Hendra Wijaya, M.T.', 'homebase' => 'Teknik Informatika', 'jabatan' => 'Lektor Kepala', 'status' => 'Aktif Mengajar', 'kuota_pa' => '8 Mahasiswa'],
            ['nidn' => '0420048102', 'nama' => 'Dr. Aris Subagyo, M.T.', 'homebase' => 'Teknik Informatika', 'jabatan' => 'Lektor', 'status' => 'Aktif Mengajar', 'kuota_pa' => '6 Mahasiswa'],
            ['nidn' => '0403116801', 'nama' => 'Prof. Dr. Ir. Hendra Kusuma', 'homebase' => 'Teknik Informatika', 'jabatan' => 'Guru Besar', 'status' => 'Aktif Mengajar', 'kuota_pa' => '10 Mahasiswa'],
            ['nidn' => '0418058603', 'nama' => 'Ferry Sandi, S.T., M.Sc.', 'homebase' => 'Teknik Informatika', 'jabatan' => 'Asisten Ahli', 'status' => 'Aktif Mengajar', 'kuota_pa' => '5 Mahasiswa'],
            ['nidn' => '0411037201', 'nama' => 'Ir. Bambang Wijaya, M.T.', 'homebase' => 'Teknik Informatika', 'jabatan' => 'Lektor', 'status' => 'Aktif Mengajar', 'kuota_pa' => '7 Mahasiswa'],
        ]);

        // 2. Data Awal Mahasiswa
        DB::table('mahasiswas')->insertOrIgnore([
            ['nim' => '220101001', 'nama' => 'Ahmad Fauzi', 'prodi' => 'TI', 'prodi_nama' => 'Teknik Informatika', 'kelas' => 'Kelas A', 'batch' => '2023', 'semester' => 4, 'status' => 'Aktif', 'ukt' => 'Lunas'],
            ['nim' => '230101002', 'nama' => 'Siti Nurhaliza', 'prodi' => 'TI', 'prodi_nama' => 'Teknik Informatika', 'kelas' => 'Kelas A', 'batch' => '2023', 'semester' => 4, 'status' => 'Aktif', 'ukt' => 'Lunas'],
            ['nim' => '230101003', 'nama' => 'Dimas Anggara', 'prodi' => 'TI', 'prodi_nama' => 'Teknik Informatika', 'kelas' => 'Kelas B', 'batch' => '2023', 'semester' => 4, 'status' => 'Aktif', 'ukt' => 'Lunas'],
            ['nim' => '230101004', 'nama' => 'Fani Rahmawati', 'prodi' => 'TI', 'prodi_nama' => 'Teknik Informatika', 'kelas' => 'Kelas A', 'batch' => '2023', 'semester' => 4, 'status' => 'Aktif', 'ukt' => 'Belum Lunas'],
            ['nim' => '230201001', 'nama' => 'Rizky Ramadhan', 'prodi' => 'SI', 'prodi_nama' => 'Sistem Informasi', 'kelas' => 'Kelas A', 'batch' => '2023', 'semester' => 4, 'status' => 'Aktif', 'ukt' => 'Lunas'],
        ]);

        // 3. Data Awal Mata Kuliah
        DB::table('mata_kuliahs')->insertOrIgnore([
            ['kode' => 'IF2104', 'nama' => 'Sistem Basis Data', 'kelas' => 'Kelas A', 'deskripsi' => 'Kelas Pagi • Database System', 'sks' => 3, 'dosen' => 'Dr. Ir. Hendra Wijaya, M.T.', 'jadwal' => 'Senin, 08:00 - 10:30', 'ruang' => 'Lab Data (Gd. B)', 'sifat' => 'Wajib', 'status' => 'Aktif'],
            ['kode' => 'IF2101', 'nama' => 'Algoritma & Pemrograman II', 'kelas' => 'Kelas A', 'deskripsi' => 'Kelas Pagi • Core Algorithms', 'sks' => 3, 'dosen' => 'Prof. Dr. Ir. Hendra Kusuma', 'jadwal' => 'Selasa, 08:00 - 10:30', 'ruang' => 'Lab Komputer 01', 'sifat' => 'Wajib', 'status' => 'Aktif'],
            ['kode' => 'IF2103', 'nama' => 'Rekayasa Perangkat Lunak', 'kelas' => 'Kelas A', 'deskripsi' => 'Kelas Pagi • Software Lifecycle', 'sks' => 3, 'dosen' => 'Dr. Aris Subagyo, M.T.', 'jadwal' => 'Rabu, 08:00 - 10:30', 'ruang' => 'R.204', 'sifat' => 'Wajib', 'status' => 'Aktif'],
            ['kode' => 'IF2105', 'nama' => 'Arsitektur Komputer', 'kelas' => 'Kelas A', 'deskripsi' => 'Kelas Pagi • Hardware Architecture', 'sks' => 3, 'dosen' => 'Ferry Sandi, S.T., M.Sc.', 'jadwal' => 'Kamis, 08:00 - 10:30', 'ruang' => 'Lab Hardware', 'sifat' => 'Wajib', 'status' => 'Aktif'],
            ['kode' => 'IF2104', 'nama' => 'Sistem Basis Data', 'kelas' => 'Kelas B', 'deskripsi' => 'Kelas Siang • Database System', 'sks' => 3, 'dosen' => 'Dr. Ir. Hendra Wijaya, M.T.', 'jadwal' => 'Senin, 13:00 - 15:30', 'ruang' => 'Lab Data (Gd. B)', 'sifat' => 'Wajib', 'status' => 'Aktif'],
            ['kode' => 'IF2102', 'nama' => 'Sistem Operasi', 'kelas' => 'Kelas B', 'deskripsi' => 'Kelas Siang • Process & Memory', 'sks' => 3, 'dosen' => 'Dr. Aris Subagyo, M.T.', 'jadwal' => 'Selasa, 13:00 - 15:30', 'ruang' => 'R.302 (Gd. B)', 'sifat' => 'Wajib', 'status' => 'Aktif'],
            ['kode' => 'KU2001', 'nama' => 'Etika Profesi & Komunikasi', 'kelas' => 'Kelas C', 'deskripsi' => 'Kelas Malam • Professional Ethics', 'sks' => 2, 'dosen' => 'Ir. Bambang Wijaya, M.T.', 'jadwal' => 'Rabu, 18:30 - 20:10', 'ruang' => 'R.105', 'sifat' => 'Wajib', 'status' => 'Aktif'],
        ]);
    }
}