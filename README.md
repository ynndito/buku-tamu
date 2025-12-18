# Buku Tamu Digital KPU

Sistem Buku Tamu Digital untuk Komisi Pemilihan Umum (KPU) dengan fitur lengkap untuk pengunjung dan admin.

## Fitur

### Guest (Pengunjung)
- Form pengunjung dinamis (field dapat dikelola admin)
- Validasi otomatis sesuai field yang wajib diisi
- Submit data ke database

### Admin
- Login dengan session-based authentication
- Dashboard dengan statistik pengunjung
- Melihat data pengunjung dengan filter dan pencarian
- Mengelola form field (tambah/hapus/aktifkan/nonaktifkan)
- Export laporan CSV
- Export laporan PDF (bulanan)

## Teknologi

- **Backend**: PHP Native
- **Database**: MySQL
- **PDF Generator**: Dompdf
- **Frontend**: HTML + Tailwind CSS
- **Database Access**: PDO
- **Authentication**: PHP Session

## Instalasi

### 1. Persyaratan
- PHP >= 7.4
- MySQL/MariaDB
- XAMPP / Laragon / Web Server dengan PHP & MySQL
- Composer (untuk install Dompdf)

### 2. Setup Database

1. Import database:
   ```sql
   mysql -u root -p < sql/buku_tamu.sql
   ```
   Atau buka phpMyAdmin dan import file `sql/buku_tamu.sql`

2. Konfigurasi database di `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'buku_tamu_kpu');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

### 3. Install Dependencies

Install Dompdf menggunakan Composer:
```bash
composer install
```

Atau jika belum ada Composer, download Dompdf manual:
```bash
mkdir -p vendor/dompdf
cd vendor/dompdf
git clone https://github.com/dompdf/dompdf.git .
```

### 4. Struktur Folder

Pastikan struktur folder sesuai:
```
/buku-tamu/
├── index.html
├── login.html
├── logout.php
├── composer.json
├── config/
│   ├── database.php
│   └── auth.php
├── auth/
│   └── login.php
├── api/
│   ├── guest-submit.php
│   ├── visitors-list.php
│   ├── statistics.php
│   ├── export-csv.php
│   ├── export-pdf.php
│   ├── form-fields.php
│   ├── form-field-create.php
│   └── form-field-delete.php
├── admin/
│   └── dashboard.php
├── vendor/
│   └── dompdf/
└── sql/
    └── buku_tamu.sql
```

### 5. Akses Aplikasi

- **Halaman Utama**: `http://localhost/Bukutamu/index.html`
- **Login Admin**: `http://localhost/Bukutamu/login.html`

### 6. Default Credentials

- **Username**: `admin`
- **Password**: `admin123`

**PENTING**: Ganti password default setelah instalasi pertama!

## Penggunaan

### Guest (Pengunjung)
1. Buka halaman utama
2. Isi form pengunjung
3. Klik "Kirim Data"
4. Data akan tersimpan ke database

### Admin
1. Login di halaman login
2. Akses Admin Dashboard
3. Lihat statistik dan data pengunjung
4. Export laporan CSV/PDF
5. Kelola form field (tambah/hapus/aktifkan)

## API Endpoints

### Public
- `GET /api/form-fields.php` - Daftar field form aktif
- `POST /api/guest-submit.php` - Submit data pengunjung

### Admin Only (Require Authentication)
- `GET /api/visitors-list.php` - Daftar pengunjung
- `GET /api/statistics.php` - Statistik pengunjung
- `GET /api/export-csv.php` - Export CSV
- `GET /api/export-pdf.php` - Export PDF
- `GET /api/form-fields.php?admin=1` - Daftar semua field (termasuk nonaktif)
- `POST /api/form-field-create.php` - Tambah field baru
- `DELETE /api/form-field-delete.php` - Hapus field
- `PUT /api/form-field-delete.php` - Toggle aktif/nonaktif field

## Keamanan

- Prepared statements (PDO) untuk mencegah SQL injection
- Input sanitization
- Session-based authentication
- Password hashing dengan `password_hash()`
- CSRF protection (session token)

## Troubleshooting

### Error: Dompdf library tidak ditemukan
```bash
composer install
```
Atau pastikan folder `vendor/dompdf` ada.

### Error: Database connection failed
- Pastikan MySQL berjalan
- Periksa konfigurasi di `config/database.php`
- Pastikan database `buku_tamu_kpu` sudah dibuat

### Error: Unauthorized di API
- Pastikan sudah login sebagai admin
- Periksa session PHP berfungsi
- Cek cookie browser

## Lisensi

Proyek ini dibuat untuk keperluan internal KPU.

## Support

Untuk pertanyaan atau masalah, hubungi tim pengembang.

