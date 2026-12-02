(function () {
  const origSetItem = Storage.prototype.setItem;
  const origRemoveItem = Storage.prototype.removeItem;
  let isHydrating = false;

  function postApi(url, payload) {
    fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    }).catch(err => console.error('Gagal sync ke MySQL:', err));
  }

  Storage.prototype.setItem = function (key, value) {
    origSetItem.call(this, key, value);
    if (isHydrating || this !== window.localStorage) return;

    try {
      if (key === 'siakad_master_mahasiswa_db') {
        postApi('/api/sync/mahasiswa', { items: JSON.parse(value) });
      } else if (key === 'siakad_master_dosen_db') {
        postApi('/api/sync/dosen', { items: JSON.parse(value) });
      } else if (key === 'siakad_master_matkul_db') {
        postApi('/api/sync/matkul', { items: JSON.parse(value) });
      } else if (key.startsWith('siakad_krs_enrolled_codes_')) {
        const nim = key.replace('siakad_krs_enrolled_codes_', '');
        const codes = JSON.parse(value);
        const statusKrs = localStorage.getItem('siakad_status_krs_' + nim) || 'MENUNGGU_PERSETUJUAN';
        postApi('/api/krs/save', { nim, codes, statusKrs });
      } else if (key.startsWith('siakad_status_krs_')) {
        const nim = key.replace('siakad_status_krs_', '');
        const codes = JSON.parse(localStorage.getItem('siakad_krs_enrolled_codes_' + nim) || '[]');
        postApi('/api/krs/save', { nim, codes, statusKrs: value });
      } else if (key === 'siakad_db_nilai') {
        postApi('/api/nilai/save', { items: JSON.parse(value) });
      } else if (key.startsWith('siakad_status_ukt_')) {
        const nim = key.replace('siakad_status_ukt_', '');
        const uktLabel = value.toLowerCase() === 'lunas' ? 'Lunas' : 'Belum Lunas';
        postApi('/api/ukt/update', { nim, ukt: uktLabel });
      }
    } catch (e) {
      console.error('Sync parse error:', e);
    }
  };

  Storage.prototype.removeItem = function (key) {
    origRemoveItem.call(this, key);
    if (isHydrating || this !== window.localStorage) return;

    if (key.startsWith('siakad_krs_enrolled_codes_')) {
      const nim = key.replace('siakad_krs_enrolled_codes_', '');
      postApi('/api/krs/save', { nim, codes: [], statusKrs: 'BELUM_KRS' });
    }
  };

  async function tarikDataMySQL() {
    try {
      const res = await fetch('/api/all-data');
      if (!res.ok) return;
      const data = await res.json();

      isHydrating = true;

      if (data.mahasiswa) {
        origSetItem.call(localStorage, 'siakad_master_mahasiswa_db', JSON.stringify(data.mahasiswa));
        data.mahasiswa.forEach(m => {
          origSetItem.call(localStorage, 'siakad_status_ukt_' + m.nim, (m.ukt || 'Belum Lunas').toLowerCase().replace(' ', '_'));
        });
      }
      if (data.dosen) {
        origSetItem.call(localStorage, 'siakad_master_dosen_db', JSON.stringify(data.dosen));
      }
      if (data.matkul) {
        origSetItem.call(localStorage, 'siakad_master_matkul_db', JSON.stringify(data.matkul));
      }
      if (data.nilai) {
        origSetItem.call(localStorage, 'siakad_db_nilai', JSON.stringify(data.nilai));
      }

      Object.keys(localStorage).forEach(k => {
        if (k.startsWith('siakad_krs_enrolled_codes_') || k.startsWith('siakad_status_krs_')) {
          origRemoveItem.call(localStorage, k);
        }
      });

      if (data.krs) {
        Object.entries(data.krs).forEach(([nim, info]) => {
          origSetItem.call(localStorage, 'siakad_krs_enrolled_codes_' + nim, JSON.stringify(info.codes || []));
          origSetItem.call(localStorage, 'siakad_status_krs_' + nim, info.status || 'MENUNGGU_PERSETUJUAN');
        });
      }

      isHydrating = false;

      if (typeof window.muatSemuaData === 'function') window.muatSemuaData();
      if (typeof window.muatDashboardMahasiswa === 'function') window.muatDashboardMahasiswa();
      if (typeof window.initDashboardDosen === 'function') window.initDashboardDosen();
      if (typeof window.inisialisasiKrs === 'function') window.inisialisasiKrs();
      if (typeof window.inisialisasiKhs === 'function') window.inisialisasiKhs();
      if (typeof window.renderStatusKeuangan === 'function') window.renderStatusKeuangan();
      if (typeof window.initNilaiDosen === 'function') window.initNilaiDosen();
    } catch (err) {
      isHydrating = false;
      console.error('Gagal mengambil data dari MySQL:', err);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', tarikDataMySQL);
  } else {
    tarikDataMySQL();
  }
})();