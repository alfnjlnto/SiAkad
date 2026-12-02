<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Mahasiswa
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->string('nim')->primary();
            $table->string('nama');
            $table->string('prodi'); // TI / SI
            $table->string('prodi_nama');
            $table->string('kelas')->default('Kelas A');
            $table->string('batch');
            $table->integer('semester')->default(1);
            $table->string('status')->default('Aktif');
            $table->string('ukt')->default('Belum Lunas');
            $table->timestamps();
        });

        // 2. Tabel Dosen
        Schema::create('dosens', function (Blueprint $table) {
            $table->string('nidn')->primary();
            $table->string('nama');
            $table->string('homebase');
            $table->string('jabatan');
            $table->string('status')->default('Aktif Mengajar');
            $table->string('kuota_pa')->default('8 Mahasiswa');
            $table->timestamps();
        });

        // 3. Tabel Mata Kuliah
        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama');
            $table->string('kelas')->default('Kelas A');
            $table->string('deskripsi')->nullable();
            $table->integer('sks')->default(3);
            $table->string('dosen');
            $table->string('jadwal');
            $table->string('ruang');
            $table->string('sifat')->default('Wajib');
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        // 4. Tabel KRS (Rencana Studi)
        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->string('nim');
            $table->string('kode_matkul');
            $table->string('status_krs')->default('MENUNGGU_PERSETUJUAN');
            $table->timestamps();
        });

        // 5. Tabel Nilai (DPNA & KHS)
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->string('nim');
            $table->string('kode');
            $table->string('kelas')->default('Kelas A');
            $table->float('nilai_akhir')->default(0);
            $table->string('grade')->default('-');
            $table->float('bobot')->default(0);
            $table->string('status')->default('BELUM DINILAI');
            $table->boolean('terbit')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
        Schema::dropIfExists('krs');
        Schema::dropIfExists('mata_kuliahs');
        Schema::dropIfExists('dosens');
        Schema::dropIfExists('mahasiswas');
    }
};