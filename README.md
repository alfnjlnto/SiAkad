# SIAKAD — Sistem Informasi Akademik (Laravel + MySQL/MariaDB)

![Laravel](https://img.shields.io/badge/Framework-Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/Backend-PHP_8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL_%2F_MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Frontend](https://img.shields.io/badge/Frontend-Blade_%7C_Vanilla_JS_%7C_Chart.js-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

Aplikasi **Sistem Informasi Akademik (SIAKAD)** berbasis web yang dibangun menggunakan **Laravel** dan **MySQL / MariaDB** untuk mengintegrasikan seluruh alur administrasi perkuliahan lintas peran (**Admin BAAK**, **Dosen**, **Mahasiswa**, dan **Bagian Keuangan**) secara *real-time* dan persisten.

---

## Tautan Dokumentasi & Desain (Milestone 1)

* **Dokumen Perancangan Lengkap (Hirarki Menu, ER-D Mermaid.js, & Design System):** [`docs/perancangan.md`](docs/perancangan.md)
* **Tautan Publik Proyek Figma (UI Wireframe & High-Fidelity):** [Buka Kanvas Desain Figma SIAKAD](https://www.figma.com/design/e5p5K1YObMiKH3ejAiLm72/Untitled?node-id=0-1&t=aqj4J2iqFoWx85Mm-1)

---

## Pemetaan Milestone & Struktur Direktori

Proyek ini dikembangkan menggunakan standar struktur direktori framework **Laravel** dengan pemetaan lengkap terhadap seluruh komponen tugas (Milestone 1 – Milestone 3) sebagai berikut:

| Komponen Tugas | Lokasi di Repositori (`SiAkad`) | Keterangan Implementasi |
| :--- | :--- | :--- |
| **Milestone 1** (`docs/perancangan.md`) | `docs/perancangan.md` | Hirarki menu RBAC, ER-D Mermaid.js, link Figma, & screenshot UI |
| **Milestone 2** (`layout.html`) | `resources/views/layout.blade.php` | Kerangka utama Admin Panel responsif (Sidebar, Header, Content, Footer) |
| **Milestone 3 — Dashboard** | `resources/views/dashboard.blade.php` | Ringkasan metrik IPK/SKS & grafik interaktif (`public/js/dashboard-chart.js`) |
| **Milestone 3 — Data Tabel (CRUD)** | `resources/views/data-master.blade.php` | Tabel master Mahasiswa, Dosen, & Mata Kuliah dengan aksi Tambah, Edit, Hapus |
| **Milestone 3 — Form Input & Validasi** | `resources/views/krs.blade.php` & `nilai-dosen.blade.php` | Form pengajuan KRS & input nilai DPNA dengan validasi & sinkronisasi database |
| **Milestone 3 — Laporan & Cetak** | `resources/views/khs.blade.php` | Rekap Kartu Hasil Studi (KHS), kalkulasi IP/IPK otomatis, & cetak (`print.css`) |
| **Halaman Utama / Login** | `resources/views/formlogin.blade.php` | Halaman autentikasi utama & pemilihan peran (rute `/`) |
| **Portal Layanan (SSO Hub)** | `resources/views/portal.blade.php` | Navigasi terpusat antar-modul Akademik, Dosen, BAAK, dan Keuangan |
| **Aset CSS, JS, & Gambar** | `public/css/`, `public/js/`, `public/img/` | Stylesheet Glassmorphism, logika DOM/API (`siakad-sync.js`), & aset visual |
| **Backend Controller & API** | `app/Http/Controllers/SiakadController.php` | Penanganan logika bisnis, validasi, & REST API CRUD ke MySQL / MariaDB |
| **Database Schema & Backup** | `database/migrations/` & `laravel.sql` | Skema tabel relasional Laravel & file SQL siap import |

---

## Pratinjau Antarmuka (UI Preview)

### Dashboard Akademik
![Dashboard Akademik SIAKAD](public/img/dashboard.png)

### Pusat Kendali Data Master (BAAK)
![Data Master SIAKAD](public/img/master-data.png)

---

## Fitur Utama Berdasarkan Peran (RBAC)

1. **Portal SSO & Autentikasi Multi-Role (`/` & `/portal`)**
   * Akses masuk terpusat dengan pemisahan hak akses dan navigasi cepat (*App Switcher*) untuk **Mahasiswa**, **Dosen**, **Admin BAAK**, dan **Keuangan**.
2. **Admin BAAK (`/data-master` & `/penjadwalan`)**
   * Pengelolaan data induk **Mahasiswa (PMB)**, **Dosen & Kuota PA**, serta **Kurikulum Mata Kuliah** (Tambah, Ubah, Hapus).
   * Pengaturan plotting jadwal perkuliahan, ruang kelas, hari, dan jam kuliah.
3. **SIM Keuangan (`/modul-sim`)**
   * Pemantauan status pembayaran Uang Kuliah Tunggal (UKT) mahasiswa serta verifikasi pelunasan tagihan yang terhubung langsung ke syarat pengisian KRS.
4. **Mahasiswa (`/dashboard`, `/krs`, & `/khs`)**
   * **Dashboard:** Ringkasan profil akademik, total SKS, IPK kumulatif, grafik tren IPS, dan jadwal kuliah aktif.
   * **KRS Online:** Pengambilan mata kuliah semester aktif dengan validasi otomatis status pelunasan UKT.
   * **KHS & Transkrip:** Tampilan nilai akhir per mata kuliah, perhitungan bobot mutu & IP otomatis, serta mode cetak dokumen KHS.
5. **Dosen (`/dashboard-dosen` & `/nilai-dosen`)**
   * **Dashboard Dosen PA:** Verifikasi dan persetujuan pengajuan KRS mahasiswa bimbingan akademik.
   * **Input Nilai (DPNA):** Pengisian komponen nilai akhir mahasiswa yang otomatis terkonversi menjadi grade huruf (`A`, `B`, `C`, `D`, `E`) dan langsung terbit ke halaman KHS mahasiswa.

---

## Struktur Basis Data (MySQL / MariaDB)

Sistem menggunakan 5 tabel relasional utama:
1. **`mahasiswas`** — Menyimpan NIM, nama mahasiswa, program studi, kelas, angkatan, semester aktif, status akademik, dan status pelunasan UKT.
2. **`dosens`** — Menyimpan NIDN, nama dosen, homebase program studi, jabatan fungsional, status aktif, dan kuota bimbingan PA.
3. **`mata_kuliahs`** — Menyimpan kode mata kuliah, nama mata kuliah, kelas, deskripsi, bobot SKS, dosen pengampu, jadwal, ruang, dan sifat mata kuliah.
4. **`krs`** — Menyimpan relasi pengambilan mata kuliah oleh mahasiswa (`nim`, `kode_matkul`) beserta status persetujuan Dosen PA (`status_krs`).
5. **`nilais`** — Menyimpan rekap nilai akhir mahasiswa (`nim`, `kode`, `kelas`, `nilai_akhir`, `grade`, `bobot`, `status`, dan status publikasi `terbit`).

---

## Alur Demonstrasi Sistem (End-to-End)

Untuk menguji integrasi penuh antar-role dan penyimpanan database:
1. **Admin BAAK (`/data-master`):** Tambahkan data mahasiswa baru pada tab **Data Mahasiswa**, lalu pastikan data langsung tersimpan di database.
2. **Keuangan (`/modul-sim`):** Ubah status tagihan UKT mahasiswa tersebut menjadi **Lunas**.
3. **Mahasiswa (`/krs`):** Masuk menggunakan akun/NIM mahasiswa tersebut dan ajukan pengambilan mata kuliah pada **KRS Online**.
4. **Dosen (`/dashboard-dosen` & `/nilai-dosen`):** Setujui pengajuan KRS mahasiswa pada dashboard Dosen PA, kemudian input dan terbitkan nilai akhir pada menu **Input Nilai**.
5. **Cek Hasil Akhir (`/khs`):** Buka kembali halaman **KHS** mahasiswa untuk melihat nilai dan perhitungan IP yang otomatis diperbarui dari database.

---

## Cara Instalasi & Menjalankan di Lokal

1. **Clone repositori & masuk ke direktori proyek:**
   ```bash
   git clone [https://github.com/alfnjlnto/SiAkad.git](https://github.com/alfnjlnto/SiAkad.git)
   cd SiAkad
   ```

2. **Instal dependensi PHP:**
   ```bash
   composer install
   ```

3. **Konfigurasi file environment (`.env`):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi koneksi database MySQL / MariaDB di dalam file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Siapkan Database (Pilih Salah Satu Metode):**
   * **Metode A — Import SQL (Direkomendasikan):** Buat database baru di phpMyAdmin / MariaDB, lalu **Import** file `laravel.sql` yang tersedia di direktori utama proyek.
   * **Metode B — Migrasi & Seeder Artisan:** Jalankan perintah berikut untuk membuat tabel sekaligus mengisi data awal:
     ```bash
     php artisan migrate --seed
     ```

5. **Jalankan server pengembangan Laravel:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## Teknologi yang Digunakan

* **Backend Framework:** Laravel (PHP 8.2+)
* **Database:** MySQL / MariaDB
* **Frontend & Templating:** Laravel Blade, HTML5, CSS3 (Frosted Glassmorphism UI), Vanilla JavaScript
* **Visualisasi Data:** Chart.js
* **UI/UX Prototyping:** Figma & Google Stitch