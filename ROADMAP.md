# Roadmap Simple RT

> Dokumen perencanaan pengembangan aplikasi administrasi RT.
> Terakhir diperbarui: 11 Januari 2026

---

## 📊 Status Fitur Saat Ini

| Modul | Status | Catatan |
|-------|--------|---------|
| Kependudukan (Warga & KK) | ✅ Selesai | CRUD, Import/Export |
| Keuangan (Iuran & Pengeluaran) | ✅ Selesai | CRUD, Export |
| Kas Bulanan & Kas Kegiatan | ✅ Selesai | Transaksi lengkap |
| Surat | ✅ Selesai | CRUD, Approval, Cetak PDF |
| Bantuan Sosial | ✅ Selesai | CRUD, Master Jenis |
| Sensus | ✅ Selesai | Laporan kondisi |
| DPT | ✅ Selesai | List & Export |
| Laporan | ✅ Selesai | Statistik dasar |
| Pengaturan | ✅ Selesai | Identitas RT, Logo |
| User Management | ✅ Selesai | CRUD users + UI lengkap |
| Role Permissions | ✅ Selesai | Model + UI pengaturan hak akses |

---

## 🎯 Prioritas 1: Critical (Harus Segera)

Fitur yang wajib diselesaikan untuk produksi.

### 1.1 Role-Based Access Control (RBAC) - Lanjutan
- [x] Buat model `RolePermission` dengan caching
- [x] UI pengaturan permissions per role
- [x] Method `canManageUsers()` di User model
- [ ] Buat middleware `CheckPermission` untuk validasi akses per modul
- [ ] Terapkan middleware di routes sesuai permission:
  - `manage_warga`: warga, kk, sensus
  - `manage_keuangan`: iuran, pengeluaran, kas, bantuan
  - `manage_surat`: surat
  - `approve_surat`: approval surat
  - `manage_users`: users, role-permissions
- [ ] Sembunyikan menu di sidebar berdasarkan permission
- [ ] Tambahkan policy untuk authorization di controller

### 1.2 Validasi & Keamanan
- [ ] Buat Form Request untuk setiap controller
- [ ] Validasi input yang lebih ketat (NIK, No KK, format tanggal)
- [ ] Sanitasi input untuk mencegah XSS
- [ ] Implementasi rate limiting pada form submit

### 1.3 Bug Fixes & Polish
- [ ] Review dan perbaiki error handling di semua controller
- [ ] Pastikan semua flash message konsisten
- [ ] Perbaiki responsive design untuk mobile
- [ ] Optimasi query database (eager loading)

---

## 🚀 Prioritas 2: High (Penting)

Fitur yang sangat dibutuhkan untuk operasional harian.

### 2.1 Notifikasi & Reminder
- [ ] Notifikasi iuran jatuh tempo (email/WhatsApp)
- [ ] Reminder tunggakan bulanan
- [ ] Notifikasi surat menunggu approval
- [ ] Notifikasi bantuan baru diterima

### 2.2 Laporan Lanjutan
- [ ] Export laporan warga ke PDF/Excel dengan filter
- [ ] Export laporan keuangan bulanan/tahunan
- [ ] Cetak rekap iuran per warga
- [ ] Laporan tunggakan iuran
- [ ] Grafik tren keuangan (income vs expense)

### 2.3 Audit Log
- [ ] Catat semua aktivitas CRUD (create/update/delete)
- [ ] Log login/logout user
- [ ] Tampilkan riwayat perubahan data
- [ ] Filter log berdasarkan user/tanggal/modul

---

## 📈 Prioritas 3: Medium (Berguna)

Fitur yang meningkatkan pengalaman pengguna.

### 3.1 Dashboard Enhancement
- [ ] Widget statistik real-time
- [ ] Grafik demografi warga (usia, jenis kelamin, pekerjaan)
- [ ] Grafik keuangan bulanan
- [ ] Quick actions (buat surat cepat, input iuran)
- [ ] Kalender kegiatan RT

### 3.2 Fitur Warga
- [ ] Upload foto warga
- [ ] Riwayat mutasi lengkap (masuk/keluar/pindah alamat)
- [ ] Kartu warga digital (QR Code)
- [ ] Pohon keluarga (relasi antar warga)

### 3.3 Fitur Surat Lanjutan
- [ ] Template surat yang bisa dikustomisasi
- [ ] Arsip surat digital dengan pencarian
- [ ] QR Code verifikasi keaslian surat
- [ ] Batch print surat

### 3.4 Backup & Recovery
- [ ] Backup database otomatis (daily/weekly)
- [ ] Export semua data per periode
- [ ] Restore dari backup
- [ ] Arsip data tahun sebelumnya

---

## 💡 Prioritas 4: Nice to Have (Opsional)

Fitur tambahan untuk pengembangan masa depan.

### 4.1 Integrasi External
- [ ] Integrasi WhatsApp Gateway untuk notifikasi
- [ ] Integrasi payment gateway (iuran online)
- [ ] Export ke format Dukcapil
- [ ] API untuk aplikasi mobile

### 4.2 Mobile & Accessibility
- [ ] Progressive Web App (PWA)
- [ ] Aplikasi mobile (Flutter/React Native)
- [ ] Mode offline untuk input data
- [ ] Dark mode

### 4.3 Fitur Komunitas
- [ ] Portal warga (self-service)
- [ ] Pengumuman & berita RT
- [ ] Polling & voting online
- [ ] Forum diskusi warga

### 4.4 Analytics & AI
- [ ] Prediksi tunggakan iuran
- [ ] Analisis demografi otomatis
- [ ] Rekomendasi penerima bantuan
- [ ] OCR untuk import KTP/KK

---

## 🔧 Technical Debt

Perbaikan teknis yang perlu dilakukan.

- [ ] Upgrade ke PHP 8.3 (jika tersedia)
- [ ] Tambah unit test untuk semua model
- [ ] Tambah feature test untuk semua controller
- [ ] Dokumentasi API (jika ada)
- [ ] Refactor controller yang terlalu besar (WargaController)
- [ ] Pisahkan business logic ke Service classes
- [ ] Implementasi Repository pattern
- [ ] Commit perubahan terbaru ke git

---

## 📅 Timeline Estimasi

| Fase | Target | Fokus |
|------|--------|-------|
| **Fase 1** | 1 minggu | RBAC middleware, Validasi, Bug Fixes |
| **Fase 2** | 3 minggu | Notifikasi, Laporan, Audit Log |
| **Fase 3** | 4 minggu | Dashboard, Fitur Lanjutan |
| **Fase 4** | Ongoing | Prioritas 4 + Technical Debt |

---

## 📝 Catatan

- Prioritas dapat berubah sesuai feedback pengguna
- Fitur baru harus melewati testing sebelum production
- Dokumentasi harus diperbarui setiap ada perubahan besar
- **Ada banyak perubahan yang belum di-commit, segera commit!**
