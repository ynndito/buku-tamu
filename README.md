# Buku Tamu Digital KPU

Sistem Buku Tamu Digital untuk Komisi Pemilihan Umum (KPU) dengan desain elegan bertema maroon, validasi lengkap, dan fitur export laporan siap cetak.

## 🎨 Tema & Desain

- **Warna Utama**: Maroon `#8B1538`
- **Secondary**: `#6B0F2D`
- **Framework**: Tailwind CSS (CDN)
- **Gaya**: Elegan, Profesional, Responsive

## 🏗️ Struktur Aplikasi

```
/buku-tamu
├── index.html                  # Form Guest (Tamu)
├── database.sql                # Script database
├── config/
│   └── database.php            # Konfigurasi database
├── admin/
│   ├── login.php               # Login admin
│   ├── login_check.php         # Validasi login
│   ├── logout.php              # Logout handler
│   ├── dashboard.php           # Dashboard admin
│   ├── visitors.php            # Kelola data tamu
│   ├── export.php              # Halaman export
│   └── export/
│       ├── export_pdf.php      # Export PDF (print-ready)
│       └── export_csv.php      # Export CSV
└── api/
    ├── save_visitor.php        # Simpan data tamu (guest)
    ├── add_visitor_admin.php   # Tambah data tamu (admin)
    ├── update_visitor.php      # Update data tamu
    ├── delete_visitor.php      # Hapus data tamu
    └── search_visitor.php      # Cari data tamu
```

## 📋 Fitur

### Guest (Tamu)
- ✅ Form pengisian buku tamu
- ✅ Validasi lengkap (frontend & backend)
- ✅ Auto uppercase untuk field teks
- ✅ Validasi nomor HP (10-13 digit)
- ✅ Validasi email (opsional)
- ✅ Waktu tamu otomatis dari server
- ✅ Pengikut tamu (opsional)

### Admin
- ✅ Login dengan session authentication
- ✅ Dashboard dengan statistik
- ✅ Kelola data tamu (CRUD)
- ✅ Pencarian data tamu
- ✅ Input manual data tamu (jika tamu lupa)
- ✅ Input tanggal & waktu manual
- ✅ Export PDF (print-ready, A4 Portrait)
- ✅ Export CSV (Excel compatible)

## 🗄️ Database

### Tabel `visitors`
```sql
id                  INT PRIMARY KEY AUTO_INCREMENT
nama                VARCHAR(255) NOT NULL
no_hp               VARCHAR(15) NOT NULL
email               VARCHAR(100)
instansi            VARCHAR(255) NOT NULL
tujuan_tamu         TEXT NOT NULL
jumlah_pengikut     INT DEFAULT 0
nama_pengikut       VARCHAR(255)
total_orang         INT NOT NULL DEFAULT 1
tanggal_tamu        DATE NOT NULL
waktu_tamu          TIME NOT NULL
created_at          TIMESTAMP
updated_at          TIMESTAMP
```

### Tabel `admins`
```sql
id                  INT PRIMARY KEY AUTO_INCREMENT
username            VARCHAR(50) UNIQUE NOT NULL
password            VARCHAR(255) NOT NULL
created_at          TIMESTAMP
```

## 📝 Form Guest

### Field Form:
1. **Nama Lengkap** (wajib, auto KAPITAL)
2. **Nomor HP** (wajib, 10-13 digit angka)
3. **Email** (opsional, validasi format)
4. **Tanggal Tamu** (wajib, default: hari ini)
5. **Asal / Instansi** (wajib, auto KAPITAL)
6. **Tujuan Tamu** (wajib, textarea, auto KAPITAL)
7. **Pengikut Tamu** (Ya/Tidak)
   - Jika Ya:
     - Jumlah Pengikut (wajib, minimal 1)
     - Nama Pengikut (opsional, auto KAPITAL)
   - `total_orang = 1 + jumlah_pengikut`

### Validasi:
- ✅ Frontend (JavaScript) + Backend (PHP)
- ✅ Nomor HP: regex `^[0-9]{10,13}$`
- ✅ Email: validasi format jika diisi
- ✅ Semua field teks otomatis KAPITAL
- ✅ Waktu tamu otomatis dari server (guest)

## 🔐 Keamanan

- ✅ Prepared Statements (PDO)
- ✅ Password hashing (password_hash)
- ✅ Session-based authentication
- ✅ Input sanitization
- ✅ Validasi backend wajib

## 🚀 Instalasi

### 1. Persyaratan
- PHP >= 7.4
- MySQL/MariaDB
- XAMPP / Laragon / Web Server
- Composer (untuk Dompdf)

### 2. Setup Database

```bash
# Import database
mysql -u root -p < database.sql
```

Atau via phpMyAdmin:
1. Buat database `buku_tamu`
2. Import file `database.sql`

### 3. Konfigurasi Database

Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'buku_tamu');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Install Dompdf

```bash
composer require dompdf/dompdf
```

Atau download manual ke `vendor/dompdf/`

### 5. Default Login Admin

- **Username**: `admin`
- **Password**: `admin123`

⚠️ **PENTING**: Ganti password setelah instalasi pertama!

## 📄 Export Laporan

### Export PDF
- Format: A4 Portrait
- Print-ready dengan CSS `@media print`
- Header resmi KPU
- Tabel dengan border jelas
- Footer tanda tangan
- Auto open print dialog (opsional)

### Export CSV
- UTF-8 dengan BOM (Excel compatible)
- Format bersih, siap dibuka Excel
- Semua kolom data tamu

## 🔧 Penggunaan

### Guest (Tamu)
1. Buka `index.html`
2. Isi form dengan lengkap
3. Klik "Kirim Data"
4. Data tersimpan otomatis

### Admin
1. Login di `admin/login.php`
2. Dashboard: lihat statistik
3. Kelola Data Tamu: CRUD data tamu
4. Export Laporan: pilih periode dan export PDF/CSV

## 📌 Catatan Penting

1. **Format Teks**: Semua input teks otomatis KAPITAL (kecuali email, no_hp, waktu)
2. **Waktu Tamu**: 
   - Guest: otomatis dari server
   - Admin: bisa input manual
3. **Validasi**: Wajib frontend + backend
4. **Export PDF**: Langsung siap print, tidak terpotong
5. **Database**: Nama database `buku_tamu` (bukan `buku_tamu_kpu`)

## 🐛 Troubleshooting

### Error: Dompdf tidak ditemukan
```bash
composer install
```

### Error: Database connection failed
- Pastikan MySQL berjalan
- Periksa konfigurasi di `config/database.php`
- Pastikan database `buku_tamu` sudah dibuat

### Error: Session tidak berfungsi
- Pastikan `session_start()` dipanggil
- Cek `php.ini`: `session.auto_start = 0`

## 📝 License

Proyek ini dibuat untuk keperluan internal KPU.

## 👥 Support

Untuk bantuan lebih lanjut, hubungi tim pengembang.
