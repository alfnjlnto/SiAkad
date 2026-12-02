<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class SiakadController extends Controller
{
    // 1. Ambil seluruh data SIAKAD dari MySQL
    public function getAllData()
    {
        $mahasiswas = DB::table('mahasiswas')->orderBy('nim')->get()->map(function ($m) {
            return [
                'nim' => $m->nim,
                'nama' => $m->nama,
                'prodi' => $m->prodi,
                'prodiNama' => $m->prodi_nama,
                'kelas' => $m->kelas,
                'batch' => $m->batch,
                'semester' => (int) $m->semester,
                'status' => $m->status,
                'ukt' => $m->ukt,
            ];
        });

        $dosens = DB::table('dosens')->orderBy('nidn')->get()->map(function ($d) {
            return [
                'nidn' => $d->nidn,
                'nama' => $d->nama,
                'homebase' => $d->homebase,
                'jabatan' => $d->jabatan,
                'status' => $d->status,
                'kuotaPa' => $d->kuota_pa,
            ];
        });

        $matkuls = DB::table('mata_kuliahs')->orderBy('kode')->get()->map(function ($mk) {
            return [
                'id' => $mk->id,
                'kode' => $mk->kode,
                'nama' => $mk->nama,
                'kelas' => $mk->kelas,
                'deskripsi' => $mk->deskripsi,
                'sks' => (int) $mk->sks,
                'dosen' => $mk->dosen,
                'jadwal' => $mk->jadwal,
                'ruang' => $mk->ruang,
                'sifat' => $mk->sifat,
                'status' => $mk->status,
            ];
        });

        $krsRows = DB::table('krs')->get();
        $krsByNim = [];
        foreach ($krsRows as $row) {
            if (!isset($krsByNim[$row->nim])) {
                $krsByNim[$row->nim] = [
                    'codes' => [],
                    'status' => $row->status_krs,
                ];
            }
            $krsByNim[$row->nim]['codes'][] = $row->kode_matkul;
            $krsByNim[$row->nim]['status'] = $row->status_krs;
        }

        $nilais = DB::table('nilais')->get()->map(function ($n) {
            return [
                'id' => $n->id,
                'nim' => $n->nim,
                'kode' => $n->kode,
                'kelas' => $n->kelas,
                'nilaiAkhir' => (float) $n->nilai_akhir,
                'grade' => $n->grade,
                'bobot' => (float) $n->bobot,
                'status' => $n->status,
                'terbit' => (bool) $n->terbit,
            ];
        });

        return response()->json([
            'mahasiswa' => $mahasiswas,
            'dosen' => $dosens,
            'matkul' => $matkuls,
            'krs' => $krsByNim,
            'nilai' => $nilais,
        ]);
    }

    // 2. CRUD Mahasiswa
    public function storeMahasiswa(Request $request)
    {
        DB::table('mahasiswas')->insert([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'prodi_nama' => $request->prodi === 'TI' ? 'Teknik Informatika' : 'Sistem Informasi',
            'kelas' => $request->kelas ?? 'Kelas A',
            'batch' => $request->batch ?? '2024',
            'semester' => $request->semester ?? 1,
            'status' => $request->status ?? 'Aktif',
            'ukt' => $request->ukt ?? 'Belum Lunas',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'sukses']);
    }

    public function updateMahasiswa(Request $request, $nim)
    {
        DB::table('mahasiswas')->where('nim', $nim)->update([
            'nama' => $request->nama,
            'prodi' => $request->prodi,
            'prodi_nama' => $request->prodi === 'TI' ? 'Teknik Informatika' : 'Sistem Informasi',
            'kelas' => $request->kelas,
            'batch' => $request->batch,
            'semester' => $request->semester,
            'status' => $request->status,
            'ukt' => $request->ukt,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'sukses']);
    }

    public function deleteMahasiswa($nim)
    {
        DB::table('mahasiswas')->where('nim', $nim)->delete();
        DB::table('krs')->where('nim', $nim)->delete();
        DB::table('nilais')->where('nim', $nim)->delete();

        return response()->json(['status' => 'sukses']);
    }

    // 3. CRUD Dosen
    public function storeDosen(Request $request)
    {
        DB::table('dosens')->insert([
            'nidn' => $request->nidn,
            'nama' => $request->nama,
            'homebase' => $request->homebase ?? 'Teknik Informatika',
            'jabatan' => $request->jabatan ?? 'Lektor',
            'status' => 'Aktif Mengajar',
            'kuota_pa' => $request->kuotaPa ?? '6 Mahasiswa',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'sukses']);
    }

    public function updateDosen(Request $request, $nidn)
    {
        DB::table('dosens')->where('nidn', $nidn)->update([
            'nama' => $request->nama,
            'homebase' => $request->homebase,
            'jabatan' => $request->jabatan,
            'kuota_pa' => $request->kuotaPa,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'sukses']);
    }

    public function deleteDosen($nidn)
    {
        DB::table('dosens')->where('nidn', $nidn)->delete();
        return response()->json(['status' => 'sukses']);
    }

    // 4. CRUD Mata Kuliah
    public function storeMatkul(Request $request)
    {
        DB::table('mata_kuliahs')->insert([
            'kode' => strtoupper($request->kode),
            'nama' => $request->nama,
            'kelas' => $request->kelas ?? 'Kelas A',
            'deskripsi' => ($request->kelas ?? 'Kelas A') . ' • Kelas Perkuliahan BAAK',
            'sks' => $request->sks ?? 3,
            'dosen' => $request->dosen,
            'jadwal' => $request->jadwal ?? 'Senin, 08:00 - 10:30',
            'ruang' => $request->ruang ?? 'Lab Komputer 01',
            'sifat' => $request->sifat ?? 'Wajib',
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'sukses']);
    }

    public function deleteMatkul(Request $request)
    {
        DB::table('mata_kuliahs')
            ->where('kode', $request->kode)
            ->where('kelas', $request->kelas)
            ->delete();

        return response()->json(['status' => 'sukses']);
    }

    // 5. Simpan KRS & Persetujuan Dosen PA
    public function saveKrs(Request $request)
    {
        $nim = $request->nim;
        $codes = $request->codes ?? [];
        $statusKrs = $request->statusKrs ?? 'MENUNGGU_PERSETUJUAN';

        DB::table('krs')->where('nim', $nim)->delete();

        foreach ($codes as $kode) {
            DB::table('krs')->insert([
                'nim' => $nim,
                'kode_matkul' => $kode,
                'status_krs' => $statusKrs,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['status' => 'sukses']);
    }

    public function updateStatusKrs(Request $request)
    {
        if ($request->nim === 'ALL') {
            DB::table('krs')->update([
                'status_krs' => $request->statusKrs,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('krs')->where('nim', $request->nim)->update([
                'status_krs' => $request->statusKrs,
                'updated_at' => now(),
            ]);
        }

        return response()->json(['status' => 'sukses']);
    }

    // 6. Simpan / Terbitkan Nilai DPNA Dosen
    public function saveNilai(Request $request)
    {
        $items = $request->items ?? [];

        foreach ($items as $item) {
            DB::table('nilais')->updateOrInsert(
                [
                    'nim' => $item['nim'],
                    'kode' => $item['kode'],
                    'kelas' => $item['kelas'] ?? 'Kelas A',
                ],
                [
                    'nilai_akhir' => $item['nilaiAkhir'] ?? $item['nilaiAngka'] ?? 0,
                    'grade' => $item['grade'] ?? $item['nilaiHuruf'] ?? '-',
                    'bobot' => $item['bobot'] ?? 0,
                    'status' => $item['status'] ?? $item['statusLulus'] ?? 'LULUS',
                    'terbit' => $item['terbit'] ?? true,
                    'updated_at' => now(),
                ]
            );
        }

        return response()->json(['status' => 'sukses']);
    }

    // 7. Update Status Pembayaran UKT
    public function updateUkt(Request $request)
    {
        DB::table('mahasiswas')->where('nim', $request->nim)->update([
            'ukt' => $request->ukt,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'sukses']);
    }

    // 8. Reset Database ke Data Awal
    public function resetSeeder()
    {
        DB::table('nilais')->truncate();
        DB::table('krs')->truncate();
        DB::table('mata_kuliahs')->truncate();
        DB::table('dosens')->truncate();
        DB::table('mahasiswas')->truncate();

        Artisan::call('db:seed', ['--force' => true]);

        return response()->json(['status' => 'sukses']);
    }

    // 9. Sinkronisasi Otomatis Tabel Master dari UI ke MySQL
    public function syncTable(Request $request, $table)
    {
        $items = $request->items ?? [];

        if ($table === 'mahasiswa') {
            $nims = array_column($items, 'nim');
            if (count($nims) > 0) {
                DB::table('mahasiswas')->whereNotIn('nim', $nims)->delete();
                DB::table('krs')->whereNotIn('nim', $nims)->delete();
                DB::table('nilais')->whereNotIn('nim', $nims)->delete();
            } else {
                DB::table('mahasiswas')->truncate();
            }

            foreach ($items as $m) {
                DB::table('mahasiswas')->updateOrInsert(
                    ['nim' => $m['nim']],
                    [
                        'nama' => $m['nama'],
                        'prodi' => $m['prodi'] ?? 'TI',
                        'prodi_nama' => $m['prodiNama'] ?? (($m['prodi'] ?? 'TI') === 'TI' ? 'Teknik Informatika' : 'Sistem Informasi'),
                        'kelas' => $m['kelas'] ?? 'Kelas A',
                        'batch' => $m['batch'] ?? '2024',
                        'semester' => $m['semester'] ?? 1,
                        'status' => $m['status'] ?? 'Aktif',
                        'ukt' => $m['ukt'] ?? 'Belum Lunas',
                        'updated_at' => now(),
                    ]
                );
            }
        } elseif ($table === 'dosen') {
            $nidns = array_column($items, 'nidn');
            if (count($nidns) > 0) {
                DB::table('dosens')->whereNotIn('nidn', $nidns)->delete();
            } else {
                DB::table('dosens')->truncate();
            }

            foreach ($items as $d) {
                DB::table('dosens')->updateOrInsert(
                    ['nidn' => $d['nidn']],
                    [
                        'nama' => $d['nama'],
                        'homebase' => $d['homebase'] ?? 'Teknik Informatika',
                        'jabatan' => $d['jabatan'] ?? 'Lektor',
                        'status' => $d['status'] ?? 'Aktif Mengajar',
                        'kuota_pa' => $d['kuotaPa'] ?? '6 Mahasiswa',
                        'updated_at' => now(),
                    ]
                );
            }
        } elseif ($table === 'matkul') {
            DB::table('mata_kuliahs')->truncate();
            foreach ($items as $mk) {
                DB::table('mata_kuliahs')->insert([
                    'kode' => strtoupper($mk['kode']),
                    'nama' => $mk['nama'],
                    'kelas' => $mk['kelas'] ?? 'Kelas A',
                    'deskripsi' => $mk['deskripsi'] ?? (($mk['kelas'] ?? 'Kelas A') . ' • Kelas Perkuliahan BAAK'),
                    'sks' => $mk['sks'] ?? 3,
                    'dosen' => $mk['dosen'] ?? '-',
                    'jadwal' => $mk['jadwal'] ?? 'Senin, 08:00 - 10:30',
                    'ruang' => $mk['ruang'] ?? 'Lab Komputer 01',
                    'sifat' => $mk['sifat'] ?? 'Wajib',
                    'status' => $mk['status'] ?? 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return response()->json(['status' => 'sukses']);
    }
}