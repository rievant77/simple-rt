# Roadmap Simple RT

> Dokumen perencanaan pengembangan aplikasi administrasi RT.
> Terakhir diperbarui: 14 Januari 2026

---

## 📊 Status Fitur Saat Ini

| Modul                          | Status     | Catatan                                          |
| ------------------------------ | ---------- | ------------------------------------------------ |
| Kependudukan (Warga & KK)      | ✅ Selesai | CRUD, Import/Export, Foto warga                  |
| Keuangan (Iuran & Pengeluaran) | ✅ Selesai | CRUD, Export, Master Jenis                       |
| Kas Bulanan & Kas Kegiatan     | ✅ Selesai | Transaksi lengkap                                |
| Surat                          | ✅ Selesai | CRUD, Approval, Cetak PDF, Template Berita Acara |
| Bantuan Sosial                 | ✅ Selesai | CRUD, Master Jenis, Kelompok Rentan              |
| Sensus                         | ✅ Selesai | Laporan kondisi, mutasi                          |
| DPT                            | ✅ Selesai | List & Export                                    |
| Laporan                        | ✅ Selesai | Statistik dasar                                  |
| Pengaturan                     | ✅ Selesai | Identitas RT, Logo, PWA Meta                     |
| User Management                | ✅ Selesai | CRUD users, UI lengkap                           |
| Role Permissions               | ✅ Selesai | Model, UI pengaturan, Middleware CheckPermission |
| Daftar Hadir                   | ✅ Selesai | Template & Generate                              |
| Notifications                  | ✅ Selesai | Model, Controller, UI                            |

---

## 🎯 Prioritas 1: Critical (Harus Segera)

Fitur yang wajib diselesaikan untuk produksi.

### 1.1 Role-Based Access Control (RBAC) - Finalisasi

- [x] Buat model `RolePermission` dengan caching
- [x] UI pengaturan permissions per role
- [x] Method helper di User model (`canManageUsers()`, dll)
- [x] Buat middleware `CheckPermission` untuk validasi akses per modul
- [x] Terapkan middleware di routes sesuai permission
- [x] Sembunyikan menu di sidebar berdasarkan permission
- [x] **Policies untuk authorization granular** - 7 Policies ada & diterapkan via `$this->authorize()`
- [x] Verify semua route sudah terproteksi dengan middleware
- [ ] Tambahkan seeder khusus untuk role permissions yang bisa di-reset

### 1.2 Validasi & Keamanan

- [x] **Form Request untuk semua controller** - 24 Form Request files (semua controller utama)
- [x] Validasi NIK (16 digit, valid format Indonesia)
- [x] Validasi No KK (16 digit)
- [x] Validasi tanggal yang lebih ketat
- [ ] Sanitasi input untuk mencegah XSS (trim, strip tags)
- [ ] Implementasi rate limiting pada form submit (throttle middleware)
- [x] Validasi file upload (mime type, max size, allowed extensions)
- [ ] CORS headers untuk production (jika di-deploy di domain berbeda)

### 1.3 Error Handling & Bug Fixes

- [x] **Try-catch di semua controller methods** - 7 controllers utama sudah ada try-catch
- [x] Pastikan semua flash message konsisten
- [x] Custom exception handler untuk user-friendly error messages
- [ ] Review dan perbaiki responsive design untuk mobile
- [ ] Optimasi query database (cegah N+1, tambahkan eager loading)
- [ ] Handle edge cases (data kosong, invalid foreign keys, dll)
- [ ] Validasi soft delete relationships

---

## 🚀 Prioritas 2: High (Penting)

Fitur yang sangat dibutuhkan untuk operasional harian.

### 2.1 Testing Coverage

- [ ] **Tambah unit test untuk semua Models** - saat ini hanya default Laravel tests
- [ ] **Tambah feature test untuk semua Controllers** - coverage ~0%
- [ ] Test untuk RBAC/permissions
- [ ] Test untuk business logic (scoring bantuan, DPT eligibility, dll)
- [ ] Test untuk import/export Excel
- [ ] Test untuk form validation

### 2.2 Notifikasi & Reminder

- [x] Reminder tunggakan bulanan - via `ReminderService` + Scheduler
- [x] Notifikasi surat menunggu approval - via `ReminderService`
- [x] Notifikasi bantuan baru diterima - via `ReminderService`

### 2.3 Laporan Lanjutan

- [ ] Export laporan warga ke PDF dengan filter
- [ ] Export laporan keuangan bulanan/tahunan ke PDF
- [ ] Cetak rekap iuran per warga
- [ ] Laporan tunggakan iuran (detail per KK)
- [ ] Grafik tren keuangan (income vs expense) - Chart.js/Livewire Charts
- [ ] Laporan sensus bulanan
- [ ] Laporan bantuan per jenis

### 2.4 Audit Log

- [x] Buat table `activity_logs`
- [x] Catat semua aktivitas CRUD (create/update/delete) - Terimplementasi di 7 controllers
- [x] Log login/logout user (Audit authentication)
- [x] Log approval surat
- [x] Tampilkan riwayat perubahan data
- [x] Filter log berdasarkan user/tanggal/modul
- [ ] Export log to CSV/Excel
- [ ] Auto cleanup old logs (retention policy)

---

## 📈 Prioritas 3: Medium (Berguna)

Fitur yang meningkatkan pengalaman pengguna.

### 3.1 Dashboard Enhancement

- [ ] Widget statistik real-time (Livewire?)
- [ ] Grafik demografi warga (usia, jenis kelamin, pekerjaan)
- [ ] Grafik keuangan bulanan
- [ ] Quick actions (buat surat cepat, input iuran)
- [ ] Kalender kegiatan RT
- [ ] Alert/reminder dashboard (tunggakan, surat pending)

### 3.2 Fitur Warga Lanjutan

- [x] Upload foto warga (sudah ada image cropper)
- [ ] Riwayat mutasi lengkap (masuk/keluar/pindah alamat)
- [ ] Kartu warga digital (QR Code)
- [ ] Pohon keluarga (relasi antar warga visual)
- [ ] Search warga advanced (multiple filters)
- [ ] Bulk actions (ubah status, assign KK, dll)

### 3.3 Fitur Surat Lanjutan

- [ ] Template surat yang bisa dikustomisasi (WYSIWYG editor)
- [ ] Arsip surat digital dengan pencarian full-text
- [ ] QR Code verifikasi keaslian surat
- [ ] Batch print surat
- [ ] Watermark pada surat yang sudah dicetak

### 3.4 Backup & Recovery

- [ ] Backup database otomatis (daily/weekly)
- [ ] Export semua data per periode (full dump)
- [ ] Restore dari backup (admin UI)
- [ ] Arsip data tahun sebelumnya
- [ ] Schedule backup via Laravel Scheduler

---

## 💡 Prioritas 4: Nice to Have (Opsional)

Fitur tambahan untuk pengembangan masa depan.

### 4.1 Integrasi External

- [x] PWA meta tags sudah ada
- [ ] Integrasi WhatsApp Gateway untuk notifikasi (Twilio, Fonnte, dll)
- [ ] Integrasi payment gateway (Midtrans, Xendit untuk iuran online)
- [ ] Export ke format Dukcapil (CSV dengan format khusus)
- [ ] Integration dengan desa/digital services

### 4.2 Mobile & Accessibility

- [x] PWA basic sudah (manifest.json, service worker)
- [ ] Service worker untuk offline mode
- [ ] Aplikasi mobile native (Flutter/React Native)
- [ ] Dark mode
- [ ] A11y compliance (screen reader, keyboard navigation)

### 4.3 Fitur Komunitas

- [ ] Portal warga (self-service untuk cek iuran, request surat)
- [ ] Pengumuman & berita RT
- [ ] Polling & voting online
- [ ] Forum diskusi warga
- [ ] Galeri kegiatan RT

### 4.4 Analytics & AI

- [ ] Prediksi tunggakan iuran (machine learning model)
- [ ] Analisis demografi otomatis
- [ ] Rekomendasi penerima bantuan berdasarkan scoring
- [ ] OCR untuk import KTP/KK (Tesseract.js)
- [ ] Smart search dengan autocomplete

---

## 🔧 Technical Debt

Perbaikan teknis yang perlu dilakukan.

### Code Quality

- [ ] Refactor controller yang terlalu besar (`WargaController` 315 baris)
- [ ] Pisahkan business logic ke Service classes
- [ ] Implementasi Repository pattern (optional)
- [ ] Konsistenkan naming convention
- [ ] Tambah PHPDoc comments untuk semua classes/methods
- [ ] Setup PHP CS Fixer / Laravel Pint untuk auto-formatting

### Performance

- [ ] Optimasi query database (cegah N+1 problem)
- [ ] Caching untuk data master (jenis iuran, jenis bantuan, settings)
- [ ] Lazy load relationships di views
- [ ] Database indexing untuk columns yang sering di-query
- [ ] Implementasi queue workers untuk heavy jobs
- [ ] Optimize assets (minify, gzip, CDN)

### Security

- [ ] Security audit (Laravel Security Checklist)
- [ ] CORS configuration
- [ ] CSRF token validation
- [ ] Rate limiting untuk API & forms
- [ ] Password policy enforcement
- [ ] Two-factor authentication (2FA)

### Deployment & DevOps

- [ ] Docker containerization
- [ ] CI/CD pipeline (GitHub Actions, GitLab CI)
- [ ] Environment-specific configurations
- [ ] Monitoring & logging (Sentry, LogRocket)
- [ ] SSL/TLS setup
- [ ] Backup automation

### Testing

- [ ] Target test coverage minimal 70%
- [ ] Integration tests
- [ ] E2E tests (Playwright/Dusk)
- [ ] Load testing (JMeter, k6)
- [ ] Security testing (OWASP ZAP)

### Documentation

- [ ] API documentation (Swagger/OpenAPI)
- [ ] Developer documentation (architecture, patterns)
- [ ] User manual (admin RT, pengurus RT)
- [ ] Deployment guide
- [ ] Troubleshooting guide
- [ ] Changelog file

---

## 📅 Timeline Estimasi

| Fase       | Target   | Fokus                                                  | Deadline    |
| ---------- | -------- | ------------------------------------------------------ | ----------- |
| **Fase 1** | 1 minggu | RBAC Policies, Validasi (Form Request), Error Handling | 21 Jan 2026 |
| **Fase 2** | 2 minggu | Testing Coverage, Audit Log                            | 4 Feb 2026  |
| **Fase 3** | 3 minggu | Notifikasi, Laporan Lanjutan                           | 25 Feb 2026 |
| **Fase 4** | 4 minggu | Dashboard Enhancement, API                             | 25 Mar 2026 |
| **Fase 5** | Ongoing  | Prioritas 4 + Technical Debt                           | -           |

---

## 📝 Catatan Penting

- ✅ Laravel 12.45.2 sudah terinstall
- ✅ 157 routes sudah terdaftar
- ✅ 24 migrations sudah dijalankan
- ✅ RBAC middleware sudah diterapkan di routes
- ✅ 7 Policies sudah dibuat dan digunakan di controllers
- ✅ 24 Form Request sudah dibuat
- ✅ ActivityLog sudah diimplementasi di 7 controllers + Auth
- ✅ Custom Exception Handler sudah ada
- ✅ ReminderService + Scheduler sudah berjalan
- ❌ **Testing coverage masih rendah** - perlu ditambah
- ⚠️ **Perlu di-commit** - banyak perubahan
- Prioritas dapat berubah sesuai feedback pengguna
- Fitur baru harus melewati testing sebelum production
- Dokumentasi harus diperbarui setiap ada perubahan besar

---

## 🔑 Akun Demo Default

| Role       | Email                 | Password | Access                    |
| ---------- | --------------------- | -------- | ------------------------- |
| Superuser  | admin@sirt.local      | password | Full access               |
| Ketua RT   | ketua@sirt.local      | password | Approve surat, monitoring |
| Sekretaris | sekretaris@sirt.local | password | Warga, KK, Surat          |
| Bendahara  | bendahara@sirt.local  | password | Iuran, Pengeluaran, Kas   |

---

## 📊 Progress Tracking

- **Total Tasks**: 150+ items
- **Completed**: ~90 tasks (60%)
- **In Progress**: ~10 tasks (7%)
- **Pending**: ~50 tasks (33%)

**Overall Progress**: ████████████░░░░░░ 60%

---

## 🕐 Update Terakhir

**18 Januari 2026**:

- ✅ Implementasi ActivityLog di 7 controllers + Auth (login/logout)
- ✅ Policies digunakan di WargaController, KartuKeluargaController
- ✅ 4 Form Request baru: KelompokRentan, TemplateBeritaAcara, TransaksiKegiatan
- ✅ Custom Exception Handler (404, 403)
- ✅ Laravel Scheduler untuk reminders
