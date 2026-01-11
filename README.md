# Simple RT

Aplikasi administrasi RT untuk mengelola data kependudukan, keuangan, surat, bantuan sosial, dan laporan operasional. Proyek ini menargetkan kebutuhan admin RT (ketua/sekretaris/bendahara) sekaligus menyediakan panduan setup bagi developer.

## Fitur Utama

- Kependudukan: data warga, kartu keluarga, impor/ekspor.
- Keuangan: iuran bulanan, pengeluaran, kas bulanan, kas kegiatan.
- Surat: pembuatan, penomoran otomatis, approval, cetak.
- Bantuan sosial: pencatatan bantuan, master jenis bantuan.
- Sensus: laporan kondisi (sakit, meninggal, pindah).
- DPT: daftar pemilih tetap + export.
- Laporan ringkas: statistik demografi dan keuangan.
- Pengaturan: identitas RT, format surat, logo.

## Peran & Akses

Role yang tersedia: `superuser`, `ketua_rt`, `sekretaris`, `bendahara`.

Rekomendasi akses:
- `superuser`: semua modul.
- `ketua_rt`: approval surat, pemantauan laporan.
- `sekretaris`: warga/KK/surat.
- `bendahara`: iuran/pengeluaran/kas.

Catatan: implementasi kontrol akses per role masih perlu ditegaskan di middleware/policy.

## Panduan Admin RT

### Alur Operasional

1. Lengkapi data KK dan warga.
2. Input iuran rutin dan pengeluaran.
3. Kelola surat (buat, approval, cetak).
4. Catat bantuan sosial dan sensus jika ada kejadian khusus.
5. Gunakan laporan untuk rekap bulanan.

### Modul Kependudukan

- Tambah/ubah warga dan KK.
- Gunakan fitur impor untuk input massal.
- Pastikan status kependudukan selalu terbarui.

### Modul Keuangan

- Input iuran per bulan dan status pembayaran.
- Catat pengeluaran beserta bukti.
- Pantau kas bulanan dan kas kegiatan.

### Modul Surat

- Buat surat untuk warga (personal) atau umum (publik).
- Lakukan approval oleh ketua RT sebelum dicetak.
- Pastikan format nomor surat sudah sesuai di pengaturan.

### Modul Bantuan & Sensus

- Catat bantuan yang diterima warga dan statusnya.
- Laporkan sensus (pindah/meninggal/sakit) agar data tetap akurat.

## Setup Developer

### Kebutuhan

- PHP 8.2+
- Composer
- Node.js + npm
- MySQL/MariaDB

### Instalasi

```bash
composer install
npm install
```

### Konfigurasi Lingkungan

1. Salin `.env.example` ke `.env`.
2. Atur koneksi database (lihat `DB_*`).
3. Generate key aplikasi:

```bash
php artisan key:generate
```

### Migrasi & Seed

```bash
php artisan migrate
php artisan db:seed
```

### Menjalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Atau gunakan script komposer:

```bash
composer run dev
```

### Storage

```bash
php artisan storage:link
```

## Testing

```bash
php artisan test
```

## Deployment Notes

- Pastikan `APP_ENV`, `APP_DEBUG`, dan konfigurasi database sesuai produksi.
- Jalankan `npm run build` untuk asset produksi.
- Gunakan queue worker jika fitur notifikasi atau job digunakan.

## Roadmap

Lihat file `ROADMAP.md` untuk rencana pengembangan.
