const root = document.documentElement;
let tunda;

const selesai = () => {
    clearTimeout(tunda);
    root.classList.remove('memuat');
};

// Halaman siap (font dan ikon sudah dimuat)
if (document.readyState === 'complete') selesai();
else window.addEventListener('load', selesai);

// Kembali lewat tombol "back" browser
window.addEventListener('pageshow', selesai);

// Tampilkan skeleton hanya jika pindah halaman terasa lambat
const mulaiMemuat = () => {
    tunda = setTimeout(() => root.classList.add('memuat'), 200);
};

document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey) return;
    if (a.target === '_blank' || a.origin !== location.origin || a.pathname === location.pathname) return;
    mulaiMemuat();
});

document.addEventListener('submit', (e) => {
    if (!e.defaultPrevented && e.target.method !== 'dialog') mulaiMemuat();
});

// Dialog "Cara pakai"
document.querySelectorAll('[data-buka]').forEach((tombol) => {
    tombol.addEventListener('click', () => document.getElementById(tombol.dataset.buka).showModal());
});

// Perbandingan: satu pasangan per layar
const form = document.getElementById('form-banding');

if (form) {
    const langkah = [...form.querySelectorAll('[data-langkah]')];
    const el = (nama) => form.querySelector(`[data-${nama}]`);
    const terjawab = (bagian) => bagian.querySelector('input:checked') !== null;

    const ringkasan = el('ringkasan');

    // Hitungan yang sama dengan AhpCalculator, hanya untuk bar. Keputusan tetap di server.
    const hitungCr = () => {
        const id = [...new Set(langkah.flatMap((l) => l.dataset.langkah.split('_')))];
        const n = id.length;
        const m = id.map(() => Array(n).fill(1));

        for (const l of langkah) {
            const [a, b] = l.dataset.langkah.split('_').map((k) => id.indexOf(k));
            const s = Number(l.querySelector('input:checked').value);
            const t = Math.abs(s) + 1;
            const kebalikan = Math.round(100 / t) / 100; // sama dengan AhpCalculator
            [m[a][b], m[b][a]] = s <= 0 ? [t, kebalikan] : [kebalikan, t];
        }

        const kolom = id.map((_, j) => m.reduce((t, baris) => t + baris[j], 0));
        const bobot = m.map((baris) => baris.reduce((t, v, j) => t + v / kolom[j], 0) / n);
        const lambda = m.reduce((t, baris, i) => t + baris.reduce((u, v, j) => u + v * bobot[j], 0) / bobot[i], 0) / n;
        const indeksAcak = { 3: 0.58, 4: 0.9, 5: 1.12, 6: 1.24, 7: 1.32 };

        return (lambda - n) / (n - 1) / indeksAcak[n];
    };

    // Posisi -1 adalah layar "jawaban bertabrakan"
    let posisi = ringkasan ? -1 : Math.max(0, langkah.findIndex((l) => !terjawab(l)));

    const tampilkan = () => {
        langkah.forEach((l, i) => { l.hidden = i !== posisi; });

        const semua = langkah.every(terjawab);
        const terakhir = posisi === langkah.length - 1;

        if (ringkasan) {
            ringkasan.hidden = posisi >= 0;
            el('ke-ringkasan').hidden = posisi < 0;
        }
        el('kembali').style.visibility = posisi > 0 ? 'visible' : 'hidden';
        el('lanjut').hidden = terakhir || posisi < 0;
        el('lanjut').disabled = posisi >= 0 && !terjawab(langkah[posisi]);
        el('kirim').hidden = !semua;

        // Di layar cek jawaban, bar menunjukkan kecocokan: penuh berarti lolos (CR <= 0,1)
        if (posisi < 0) {
            const cr = hitungCr();
            const persen = cr <= 0.1 ? 100 : Math.floor((0.1 / cr) * 100);
            el('hitungan').textContent = persen === 100 ? 'Sudah cocok' : `Kecocokan ${persen}%`;
            el('bilah').style.width = `${persen}%`;
            // Belum penuh pun bisa dikirim, supaya daftar bentrokan diperbarui server
            el('tombol').hidden = false;
            el('kirim').textContent = persen === 100 ? 'Selesai' : 'Cek ulang';
            el('kirim').disabled = persen < 100 && !form.querySelector('[data-diubah]');
        } else {
            el('hitungan').textContent = `${posisi + 1} dari ${langkah.length}`;
            el('bilah').style.width = `${(langkah.filter(terjawab).length / langkah.length) * 100}%`;
            el('tombol').hidden = false;
            el('kirim').textContent = 'Selesai';
            el('kirim').disabled = false;
        }
        // Hanya satu tombol utama: kalau semua terjawab, "Selesai" yang ditonjolkan
        el('lanjut').classList.toggle('tombol-utama', !semua);
        el('lanjut').classList.toggle('tombol-garis', semua);
    };

    el('kembali').addEventListener('click', () => { posisi--; tampilkan(); window.scrollTo(0, 0); });
    el('lanjut').addEventListener('click', () => { posisi++; tampilkan(); window.scrollTo(0, 0); });
    form.addEventListener('change', (e) => {
        const kunci = e.target.closest('[data-langkah]')?.dataset.langkah;
        form.querySelectorAll(`[data-butir="${kunci}"], [data-kotak="${kunci}"]`)
            .forEach((tanda) => { tanda.dataset.diubah = ''; });
        tampilkan();
    });

    form.querySelectorAll('[data-lompat]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            posisi = langkah.findIndex((l) => l.dataset.langkah === tombol.dataset.lompat);
            tampilkan();
            window.scrollTo(0, 0);
        });
    });
    el('ke-ringkasan')?.addEventListener('click', () => { posisi = -1; tampilkan(); window.scrollTo(0, 0); });
    el('keluar').addEventListener('click', (e) => {
        if (!confirm('Keluar sekarang? Jawabanmu belum disimpan.')) e.preventDefault();
    });

    tampilkan();
}

// Matriks tempat (admin): isi cermin, bobot, dan CR langsung. Penentu akhirnya tetap server.
const matriks = document.querySelector('[data-matriks]');

if (matriks) {
    const n = Number(matriks.dataset.matriks);
    const pilihan = [...matriks.querySelectorAll('select')];
    const tulis = (angka) => angka.toFixed(4).replace('.', ',');

    const hitung = () => {
        const m = Array.from({ length: n }, () => Array(n).fill(1));

        for (const s of pilihan) {
            const { i, j } = s.dataset;
            const cermin = matriks.querySelector(`[data-cermin="${i}-${j}"]`);
            if (s.value === '') { cermin.textContent = '-'; continue; }

            const v = Number(s.value);
            const t = Math.abs(v) + 1;
            const kebalikan = Math.round(100 / t) / 100; // sama dengan AhpCalculator
            [m[i][j], m[j][i]] = v <= 0 ? [t, kebalikan] : [kebalikan, t];
            cermin.textContent = v < 0 ? `1/${t}` : String(t);
        }

        if (pilihan.some((s) => s.value === '')) return;

        const kolom = m.map((_, j) => m.reduce((jml, baris) => jml + baris[j], 0));
        const bobot = m.map((baris) => baris.reduce((jml, v, j) => jml + v / kolom[j], 0) / n);
        const lambda = m.reduce((jml, baris, i) => jml + baris.reduce((u, v, j) => u + v * bobot[j], 0) / bobot[i], 0) / n;
        const indeksAcak = { 3: 0.58, 4: 0.9, 5: 1.12, 6: 1.24, 7: 1.32, 8: 1.41, 9: 1.45, 10: 1.49 };
        const cr = (lambda - n) / (n - 1) / indeksAcak[n];

        bobot.forEach((w, i) => { document.querySelector(`[data-bobot="${i}"]`).textContent = tulis(w); });
        document.querySelector('[data-cr]').textContent = `${tulis(cr)} (${cr <= 0.1 ? 'konsisten' : 'belum konsisten'})`;
    };

    matriks.addEventListener('change', hitung);
    hitung();
}

// Kode QR dan riwayat hasil: dimuat hanya di halaman yang memakainya
if (document.querySelector('[data-simpan], [data-riwayat]')) import('./simpan.js');
