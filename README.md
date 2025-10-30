# Sistem Absensi Sekolah Dasar (SD)

Sistem absensi untuk Sekolah Dasar dengan dua metode: QR Code Dinamis dan Absensi Manual oleh Guru.

## 🚀 Fitur Utama

### 1. Absensi QR Code Dinamis
- QR Code yang diperbarui otomatis setiap 60 detik
- Token acak dengan keamanan tinggi
- Scan langsung dari kamera perangkat
- Validasi token real-time
- Masa berlaku QR Code: 60 detik

### 2. Absensi Manual Guru
- Input batch untuk seluruh kelas
- Pilihan status: Hadir, Sakit, Izin
- Filter berdasarkan tanggal dan kelas
- Rekapitulasi otomatis

### 3. Manajemen Pengguna
- Role-based access control:
  - **Admin**: Akses penuh sistem
  - **Guru**: Absensi manual kelas, rekap kelas
  - **Siswa**: Absensi QR, lihat riwayat

### 4. Dashboard & Rekap
- Statistik real-time
- Filter berdasarkan tanggal, kelas, status
- Export ke CSV/Excel
- Visualisasi data

## 📋 Persyaratan Sistem

- PHP 7.4+ atau 8.0+
- MySQL 5.7+ atau MariaDB 10.2+
- Web Server (Apache/Nginx)
- Extension PHP: mysqli, gd, json, session

## 🛠️ Instalasi

### 1. Clone/Download Repository
```bash
git clone <repository-url>
cd absensi_sd
```

### 2. Database Setup
Buat database dan import struktur:
```sql
CREATE DATABASE absensi_sd;
-- Import file database.sql
mysql -u username -p absensi_sd < database.sql
```

### 3. Konfigurasi Database
Edit file `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'absensi_sd');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
```

### 4. Konfigurasi Web Server

#### Apache
Pastikan modul berikut aktif:
- mod_rewrite
- mod_php
- mod_headers

#### Nginx
Tambahkan konfigurasi berikut:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### 5. Permission Setup
```bash
chmod -R 755 /path/to/absensi_sd
chmod -R 777 assets/images/temp/
chmod -R 777 vendor/phpqrcode/temp/
```

## 👤 Akun Default

### Admin
- Username: `admin`
- Password: `admin123`

### Guru
- Username: `ahmad.sujadi`
- Password: `guru123`

### Siswa
- Username: `ahmad.rizki`
- Password: `siswa123`

## 📁 Struktur Direktori

```
absensi_sd/
├── index.php                 # Halaman login
├── config/
│   └── database.php          # Konfigurasi database
├── includes/
│   ├── header.php           # Header template
│   ├── footer.php           # Footer template
│   └── functions.php       # Helper functions
├── pages/
│   ├── dashboard_admin.php  # Dashboard admin
│   ├── dashboard_guru.php   # Dashboard guru
│   ├── dashboard_siswa.php   # Dashboard siswa
│   ├── absensi_qr.php       # Halaman absensi QR
│   ├── absensi_manual.php   # Halaman absensi manual
│   ├── generate_qr.php      # Generator QR Code
│   ├── verifikasi_qr.php    # Verifikasi QR Code
│   └── rekap_absensi.php    # Rekap absensi
├── assets/
│   ├── js/
│   │   └── qr_refresh.js    # Auto-refresh QR
│   ├── css/
│   │   └── style.css        # Custom styles
│   └── images/
│       └── temp/            # Temporary QR images
├── vendor/
│   └── phpqrcode/          # Library QR Code
└── database.sql             # Database schema
```

## 🔧 Konfigurasi Tambahan

### Base URL
Edit `config/database.php` untuk mengatur base URL:
```php
define('BASE_URL', 'http://your-domain.com/absensi_sd');
```

### QR Code Expiration
Ubah waktu kadaluarsa QR Code (dalam detik):
```php
define('QR_EXPIRE_TIME', 60); // 60 detik
```

### Timezone
Atur timezone sesuai lokasi:
```php
date_default_timezone_set('Asia/Jakarta');
```

## 🚀 Penggunaan

### 1. Login Siswa
1. Buka halaman utama
2. Login dengan akun siswa
3. Klik menu "Absensi QR"
4. Scan QR Code dengan kamera

### 2. Absensi Manual Guru
1. Login dengan akun guru
2. Klik menu "Absensi Manual"
3. Pilih tanggal
4. Set status untuk setiap siswa
5. Klik "Simpan Absensi"

### 3. Lihat Rekap
1. Login sesuai role
2. Klik menu "Rekap Absensi"
3. Filter sesuai kebutuhan
4. Export data jika diperlukan

## 🔒 Keamanan

- Password hashing dengan bcrypt
- Session management
- Token QR dengan masa berlaku terbatas
- Input sanitization
- SQL injection prevention
- XSS protection

## 🐛 Troubleshooting

### QR Code Tidak Muncul
- Pastikan extension GD terinstall
- Check permission folder `assets/images/temp/`
- Verify PHP error logs

### Kamera Tidak Bekerja
- Pastikan browser mendukung WebRTC
- Check permission kamera browser
- Gunakan HTTPS untuk production

### Database Connection Error
- Verify database credentials
- Check MySQL service status
- Ensure database exists

## 📝 Development

### Menambahkan Fitur Baru
1. Edit file di folder `pages/`
2. Update `functions.php` untuk helper baru
3. Tambahkan styles di `assets/css/style.css`
4. Update navigasi di `includes/header.php`

### Customization
- Edit template di `includes/`
- Modify styles di `assets/css/`
- Update JavaScript di `assets/js/`

## 📄 License

MIT License - feel free to use and modify.

## 🤝 Kontribusi

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📞 Support

Untuk bantuan atau pertanyaan:
- Email: support@example.com
- Documentation: [Wiki](link-to-wiki)
- Issues: [GitHub Issues](link-to-issues)