# ✅ Checklist Verifikasi Aplikasi Buku Tamu Digital KPU

## 📋 Database
- [x] Database `buku_tamu` sudah dibuat
- [x] Tabel `visitors` dengan semua field sesuai spesifikasi
- [x] Tabel `admins` untuk login admin
- [x] Default admin user: `admin` / `admin123`

## 🎨 Frontend Guest (index.html)
- [x] Form dengan semua field sesuai spesifikasi
- [x] Auto uppercase untuk field teks (kecuali email, no_hp, waktu)
- [x] Validasi nomor HP (10-13 digit angka)
- [x] Validasi email (opsional, format valid)
- [x] Toggle pengikut tamu berfungsi
- [x] Waktu tamu otomatis dari server
- [x] Submit ke API `api/save_visitor.php`
- [x] Error handling dan pesan sukses

## 🔐 Admin Login
- [x] Halaman login (`admin/login.php`)
- [x] Validasi login (`admin/login_check.php`)
- [x] Session authentication
- [x] Logout handler (`admin/logout.php`)
- [x] Redirect jika belum login

## 📊 Admin Dashboard
- [x] Dashboard dengan statistik (`admin/dashboard.php`)
- [x] Total tamu
- [x] Tamu hari ini
- [x] Tamu bulan ini
- [x] Tamu dengan pengikut
- [x] Link ke kelola data dan export

## 📝 Admin Kelola Data Tamu
- [x] Halaman kelola data (`admin/visitors.php`)
- [x] Tampilkan semua data tamu
- [x] Pencarian data tamu
- [x] Pagination
- [x] Tambah data tamu (modal)
- [x] Edit data tamu (modal)
- [x] Hapus data tamu (konfirmasi)
- [x] Input tanggal & waktu manual (admin)

## 🔌 API Endpoints
- [x] `api/save_visitor.php` - Guest submit (POST)
- [x] `api/add_visitor_admin.php` - Admin tambah (POST)
- [x] `api/update_visitor.php` - Admin update (PUT)
- [x] `api/delete_visitor.php` - Admin delete (DELETE)
- [x] `api/search_visitor.php` - Cari data (GET)
- [x] Semua API menggunakan prepared statements
- [x] Validasi backend lengkap
- [x] Error handling

## 📄 Export Laporan
- [x] Halaman pilih periode (`admin/export.php`)
- [x] Export PDF (`admin/export/export_pdf.php`)
  - [x] Print-ready (A4 Portrait)
  - [x] Header resmi KPU
  - [x] Tabel dengan border jelas
  - [x] Footer tanda tangan
  - [x] CSS @media print
- [x] Export CSV (`admin/export/export_csv.php`)
  - [x] UTF-8 dengan BOM
  - [x] Excel compatible

## ✅ Validasi
- [x] Frontend JavaScript validasi
- [x] Backend PHP validasi
- [x] Nomor HP: 10-13 digit angka
- [x] Email: format valid (jika diisi)
- [x] Field wajib: nama, no_hp, instansi, tujuan_tamu, tanggal_tamu
- [x] Jumlah pengikut: minimal 1 jika ada pengikut
- [x] Auto uppercase untuk teks

## 🔒 Keamanan
- [x] Prepared statements (PDO)
- [x] Password hashing (password_hash)
- [x] Session authentication
- [x] Input sanitization
- [x] SQL injection prevention
- [x] XSS prevention (htmlspecialchars)

## 🎨 Desain & UI
- [x] Tema maroon (#8B1538)
- [x] Tailwind CSS
- [x] Responsive design
- [x] Animasi fade-in
- [x] Hover effects
- [x] Form styling konsisten

## 🧪 Testing Checklist

### Test Guest Form
1. [ ] Submit form dengan data lengkap - harus sukses
2. [ ] Submit tanpa nama - harus error
3. [ ] Submit dengan nomor HP < 10 digit - harus error
4. [ ] Submit dengan nomor HP > 13 digit - harus error
5. [ ] Submit dengan email tidak valid - harus error
6. [ ] Submit dengan pengikut tamu = Ya tapi jumlah kosong - harus error
7. [ ] Cek auto uppercase untuk nama, instansi, tujuan
8. [ ] Cek waktu tamu otomatis terisi

### Test Admin
1. [ ] Login dengan username/password benar - harus sukses
2. [ ] Login dengan username/password salah - harus error
3. [ ] Akses dashboard tanpa login - harus redirect ke login
4. [ ] Tambah data tamu manual - harus sukses
5. [ ] Edit data tamu - harus sukses
6. [ ] Hapus data tamu - harus sukses
7. [ ] Cari data tamu - harus menampilkan hasil
8. [ ] Export PDF - harus generate file PDF
9. [ ] Export CSV - harus generate file CSV

### Test Export
1. [ ] Export PDF dengan periode tertentu - harus berisi data sesuai periode
2. [ ] Export PDF print preview - harus tidak terpotong
3. [ ] Export CSV - harus bisa dibuka di Excel
4. [ ] Export dengan tanggal mulai > tanggal akhir - harus error atau kosong

## 📝 Catatan Penting
- Database name: `buku_tamu` (bukan `buku_tamu_kpu`)
- Default login: `admin` / `admin123`
- Install Dompdf: `composer require dompdf/dompdf`
- Pastikan session PHP aktif
- Pastikan MySQL berjalan

## 🚀 Langkah Instalasi
1. Import `database.sql` ke MySQL
2. Edit `config/database.php` jika perlu
3. Install Dompdf: `composer install`
4. Akses `index.html` untuk guest
5. Akses `admin/login.php` untuk admin

