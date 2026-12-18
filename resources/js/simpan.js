import qrcode from 'qrcode-generator';

const KUNCI = 'siapmagang.riwayat';
const BATAS = 30;

// localStorage bisa gagal (mode pribadi, data situs diblokir), jadi semuanya dibungkus.
const baca = () => {
    try {
        const data = JSON.parse(localStorage.getItem(KUNCI));
        return Array.isArray(data) ? data : [];
    } catch {
        return [];
    }
};

const tulis = (data) => {
    try {
        localStorage.setItem(KUNCI, JSON.stringify(data.slice(0, BATAS)));
    } catch { /* tidak apa-apa, riwayat hanya kemudahan */ }
};

const waktu = (iso) => {
    const t = new Date(iso);
    return Number.isNaN(t.getTime())
        ? ''
        : t.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
};

/** Gambar kode QR ke kanvas dengan ukuran kotak bulat agar tajam. */
const gambarQr = (kanvas, teks, ukuran) => {
    const qr = qrcode(0, 'M');
    qr.addData(teks);
    qr.make();

    const n = qr.getModuleCount();
    const tepi = 4; // zona tenang minimal menurut standar QR
    const sel = Math.max(1, Math.floor(ukuran / (n + tepi * 2)));
    const px = sel * (n + tepi * 2);

    kanvas.width = kanvas.height = px;
    const g = kanvas.getContext('2d');
    g.fillStyle = '#fff';
    g.fillRect(0, 0, px, px);
    g.fillStyle = '#000';
    for (let r = 0; r < n; r++) {
        for (let c = 0; c < n; c++) {
            if (qr.isDark(r, c)) g.fillRect((c + tepi) * sel, (r + tepi) * sel, sel, sel);
        }
    }
    return px;
};

const unduhQr = (url, tanggal) => {
    const qr = document.createElement('canvas');
    const px = gambarQr(qr, url, 900);

    const judul = 88;
    const hasil = document.createElement('canvas');
    hasil.width = px;
    hasil.height = px + judul;
    const g = hasil.getContext('2d');
    g.fillStyle = '#fff';
    g.fillRect(0, 0, hasil.width, hasil.height);
    g.drawImage(qr, 0, 0);
    g.fillStyle = '#800000';
    g.textAlign = 'center';
    g.font = '700 34px system-ui, sans-serif';
    g.fillText('Hasil Pilih Magang', px / 2, px + 34);
    g.fillStyle = '#261a1a';
    g.font = '500 26px system-ui, sans-serif';
    g.fillText(tanggal ? `Scan untuk melihat hasil · ${tanggal}` : 'Scan untuk melihat hasil', px / 2, px + 70);

    hasil.toBlob((blob) => {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'hasil-pilih-magang.png';
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    }, 'image/png');
};

const salin = async (input) => {
    try {
        await navigator.clipboard.writeText(input.value);
        return true;
    } catch {
        input.select();
        return document.execCommand('copy');
    }
};

// Halaman hasil: tampilkan QR, tombol unduh dan salin, simpan ke riwayat perangkat
const kartu = document.querySelector('[data-simpan]');

if (kartu) {
    const { token, nama, waktu: selesai, teratas } = kartu.dataset;
    const url = location.origin + location.pathname;

    gambarQr(kartu.querySelector('[data-qr]'), url, 384);

    const input = kartu.querySelector('[data-tautan]');
    input.value = url;

    const tanggal = waktu(selesai);
    kartu.querySelector('[data-unduh]').addEventListener('click', () => unduhQr(url, tanggal));

    const tombolSalin = kartu.querySelector('[data-salin]');
    const teksSalin = tombolSalin.querySelector('span');
    tombolSalin.addEventListener('click', async () => {
        const awal = teksSalin.textContent;
        teksSalin.textContent = (await salin(input)) ? 'Tersalin' : 'Gagal menyalin';
        setTimeout(() => { teksSalin.textContent = awal; }, 1800);
    });

    const bagikan = kartu.querySelector('[data-bagikan]');
    if (navigator.share) {
        bagikan.hidden = false;
        bagikan.addEventListener('click', () => navigator.share({ title: 'Hasil Pilih Magang', url }).catch(() => {}));
    }

    const lain = baca().filter((r) => r.token !== token);
    tulis([{ token, nama, waktu: selesai, teratas, url: location.pathname }, ...lain]);
}

// Halaman riwayat: daftar hasil yang pernah dilihat di perangkat ini
const daftar = document.querySelector('[data-riwayat]');

if (daftar) {
    const kosong = document.querySelector('[data-kosong]');
    const hapusSemua = document.querySelector('[data-hapus-semua]');
    const templat = document.getElementById('templat-riwayat');

    const gambar = () => {
        const data = baca();
        daftar.replaceChildren();
        kosong.hidden = data.length > 0;
        hapusSemua.hidden = data.length === 0;

        for (const r of data) {
            const li = templat.content.firstElementChild.cloneNode(true);
            li.querySelector('[data-nama]').textContent = r.nama;
            li.querySelector('[data-teratas]').textContent = r.teratas ? `Peringkat 1: ${r.teratas}` : '';
            li.querySelector('[data-tanggal]').textContent = waktu(r.waktu);
            li.querySelector('[data-buka]').href = r.url;
            li.querySelector('[data-hapus]').addEventListener('click', () => {
                tulis(baca().filter((x) => x.token !== r.token));
                gambar();
            });
            daftar.append(li);
        }
    };

    hapusSemua.addEventListener('click', () => {
        if (confirm('Hapus semua riwayat di perangkat ini? Hasilmu di server tidak ikut terhapus.')) {
            tulis([]);
            gambar();
        }
    });

    gambar();
}
