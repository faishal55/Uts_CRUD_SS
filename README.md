# DIY Store - E-Commerce Produk DIY

Aplikasi e-commerce untuk mengelola dan menjual produk DIY (Do It Yourself) yang dibangun dengan Laravel dan dideploy menggunakan Docker Compose.

## 📋 Daftar Isi

- [Fitur Aplikasi](#fitur-aplikasi)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi dan Menjalankan](#instalasi-dan-menjalankan)
- [Struktur Database](#struktur-database)
- [Akses Aplikasi](#akses-aplikasi)

## ✨ Fitur Aplikasi

### Admin Dashboard
- ✅ Mengelola data produk (CRUD)
- ✅ Upload foto produk
- ✅ Melihat daftar produk
- ✅ Edit dan hapus produk

### Customer Dashboard
- ✅ Melihat katalog produk
- ✅ Membuat pesanan
- ✅ Melihat riwayat pesanan
- ✅ Edit dan hapus pesanan

## 🏗️ Arsitektur Sistem

```
┌──────────────────────────────────────────────────────────────┐
│                    Docker Compose Network                     │
│                         (diystore_net)                        │
├──────────────────────────────────────────────────────────────┤
│                                                                │
│  ┌─────────────────┐    ┌─────────────────┐                  │
│  │   Web Service   │◄───│  MySQL Service  │                  │
│  │  (Laravel App)  │    │  (Database)     │                  │
│  │                 │    │                 │                  │
│  │ • Nginx         │    │ • Port: 3307    │                  │
│  │ • PHP-FPM 8.3   │    │ • DB: diystore  │                  │
│  │ • Supervisor    │    │ • Volume:       │                  │
│  │ • Port: 8080    │    │   mysql_data    │                  │
│  └─────────────────┘    └─────────────────┘                  │
│           │                      ▲                            │
│           │                      │                            │
│           ▼                      │                            │
│  ┌─────────────────────────────────────┐                     │
│  │      phpMyAdmin Service            │                     │
│  │      (Database Management)          │                     │
│  │                                     │                     │
│  │      • Port: 8081                   │                     │
│  │      • Web-based MySQL GUI          │                     │
│  └─────────────────────────────────────┘                     │
│                                                                │
└──────────────────────────────────────────────────────────────┘

                           │
                           ▼
                  ┌─────────────────┐
                  │   Host Machine  │
                  │   (Your PC)     │
                  │                 │
                  │ • Port 8080     │
                  │ • Port 8081     │
                  └─────────────────┘
```

### Komunikasi Antar Service:
- **Web Service** berkomunikasi dengan **MySQL Service** melalui hostname `mysql` pada port `3306` (internal)
- **phpMyAdmin** berkomunikasi dengan **MySQL Service** melalui hostname `mysql`
- **MySQL Data** disimpan di volume `mysql_data` untuk persistensi data
- Semua service terhubung melalui network bridge `diystore_net`

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 12.21.0
- **Frontend:** Blade Templates, Bootstrap
- **Database:** MySQL 8.0
- **Web Server:** Nginx
- **PHP:** PHP 8.3-FPM
- **Process Manager:** Supervisor
- **Containerization:** Docker & Docker Compose

## 📦 Persyaratan Sistem

Pastikan sistem Anda telah menginstal:
- Docker Desktop (untuk Windows/Mac) atau Docker Engine (untuk Linux)
- Docker Compose (biasanya sudah include di Docker Desktop)
- Minimal 2GB RAM tersedia
- Minimal 5GB disk space

Untuk memeriksa instalasi Docker:
```bash
docker --version
docker-compose --version
```

## 🚀 Instalasi dan Menjalankan

### 1. Clone atau Download Project
```bash
cd c:\laragon\www\Uts_CRUD_SS
```

### 2. Setup File Environment
Pastikan file `.env` sudah ada. Jika belum, copy dari `.env.example`:
```bash
copy .env.example .env
```

File `.env` sudah dikonfigurasi untuk Docker dengan setting:
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=diystore
DB_USERNAME=diystore_user
DB_PASSWORD=diystore_password
```

### 3. Build dan Jalankan Container
Jalankan perintah berikut untuk membangun image dan menjalankan semua service:

```bash
docker-compose up -d
```

**Penjelasan:**
- `docker-compose up`: Membangun dan menjalankan container
- `-d`: Detached mode (berjalan di background)

### 4. Tunggu Proses Build Selesai
Proses pertama kali akan memakan waktu beberapa menit untuk:
- Download base images (PHP, MySQL, phpMyAdmin)
- Install dependencies (Composer packages)
- Build application image

### 5. Generate Application Key
Setelah container berjalan, generate application key:
```bash
docker-compose exec web php artisan key:generate
```

### 6. Jalankan Database Migration
Untuk membuat tabel-tabel database:
```bash
docker-compose exec web php artisan migrate
```

### 7. Setup Storage Link
Untuk membuat symbolic link storage (agar foto produk bisa diakses):
```bash
docker-compose exec web php artisan storage:link
```

### 8. Akses Aplikasi
Buka browser dan akses:
- **Aplikasi DIY Store:** http://localhost:8080
- **phpMyAdmin:** http://localhost:8081
  - Server: `mysql`
  - Username: `diystore_user`
  - Password: `diystore_password`

## 🗄️ Struktur Database

### Tabel: `barang`
| Field       | Type         | Keterangan           |
|-------------|--------------|----------------------|
| id          | BIGINT (PK)  | ID produk            |
| nama_barang | VARCHAR(255) | Nama produk          |
| deskripsi   | TEXT         | Deskripsi produk     |
| harga       | DECIMAL      | Harga produk (Rp)    |
| stok        | INT          | Jumlah stok          |
| foto        | VARCHAR(255) | Path foto produk     |
| created_at  | TIMESTAMP    | Tanggal dibuat       |
| updated_at  | TIMESTAMP    | Tanggal diupdate     |

### Tabel: `pesanan`
| Field        | Type         | Keterangan              |
|--------------|--------------|-------------------------|
| id           | BIGINT (PK)  | ID pesanan              |
| barang_id    | BIGINT (FK)  | Relasi ke tabel barang  |
| nama_pemesan | VARCHAR(255) | Nama pelanggan          |
| jumlah       | INT          | Jumlah barang dipesan   |
| total_harga  | DECIMAL      | Total harga (Rp)        |
| alamat       | TEXT         | Alamat pengiriman       |
| created_at   | TIMESTAMP    | Tanggal pesanan dibuat  |
| updated_at   | TIMESTAMP    | Tanggal pesanan diupdate|

## 🌐 Akses Aplikasi

### URL Aplikasi:
- **Homepage:** http://localhost:8080
- **Admin Dashboard:** http://localhost:8080/admin/barang
- **Customer Dashboard:** http://localhost:8080/customer

### Halaman Admin:
- **Daftar Produk:** `/admin/barang`
- **Tambah Produk:** `/admin/barang/tambah`
- **Edit Produk:** `/admin/barang/{id}/edit`

### Halaman Customer:
- **Katalog Produk:** `/customer`
- **Pesanan Saya:** `/customer/pesanan`
- **Edit Pesanan:** `/customer/pesanan/{id}/edit`

## 🔧 Perintah Docker Compose Berguna

### Melihat Status Container
```bash
docker-compose ps
```

### Melihat Log Container
```bash
# Semua service
docker-compose logs

# Service tertentu
docker-compose logs web
docker-compose logs mysql

# Follow log real-time
docker-compose logs -f web
```

### Menghentikan Container
```bash
docker-compose stop
```

### Menjalankan Ulang Container
```bash
docker-compose start
```

### Menghentikan dan Menghapus Container
```bash
docker-compose down
```

### Menghapus Container dan Volume (WARNING: Data akan hilang!)
```bash
docker-compose down -v
```

### Rebuild Image (jika ada perubahan Dockerfile)
```bash
docker-compose up -d --build
```

### Masuk ke Container (Shell)
```bash
# Masuk ke web container
docker-compose exec web bash

# Masuk ke mysql container
docker-compose exec mysql bash
```

### Menjalankan Laravel Artisan Command
```bash
# Format umum
docker-compose exec web php artisan [command]

# Contoh:
docker-compose exec web php artisan migrate
docker-compose exec web php artisan cache:clear
docker-compose exec web php artisan config:clear
docker-compose exec web php artisan route:list
```

## 💾 Persistensi Data

Data MySQL disimpan dalam Docker volume bernama `mysql_data`. Ini berarti:
- ✅ Data tetap ada meskipun container dihapus
- ✅ Data tidak hilang saat `docker-compose down`
- ⚠️ Data akan hilang jika run `docker-compose down -v`

Untuk backup database:
```bash
docker-compose exec mysql mysqldump -u diystore_user -pdiystore_password diystore > backup.sql
```

Untuk restore database:
```bash
docker-compose exec -T mysql mysql -u diystore_user -pdiystore_password diystore < backup.sql
```

## 🐛 Troubleshooting

### Port sudah digunakan
Jika port 8080, 8081, atau 3307 sudah digunakan, edit `docker-compose.yml` dan ubah port mapping:
```yaml
ports:
  - "8090:80"  # Ganti 8080 ke 8090
```

### Container tidak bisa connect ke MySQL
Tunggu beberapa detik setelah `docker-compose up` karena MySQL butuh waktu untuk initialization.

Cek log MySQL:
```bash
docker-compose logs mysql
```

### Permission denied pada storage
Jalankan:
```bash
docker-compose exec web chmod -R 777 storage bootstrap/cache
```

### Migration error
Pastikan database sudah siap, lalu jalankan ulang:
```bash
docker-compose exec web php artisan migrate:fresh
```

## 📝 Development Mode

Jika ingin development dengan auto-reload, bisa mount source code sebagai volume. Edit `docker-compose.yml`:

```yaml
services:
  web:
    volumes:
      - .:/var/www/html
```

Namun perlu rebuild container:
```bash
docker-compose down
docker-compose up -d --build
```

## 📧 Kontak & Support

Jika ada pertanyaan atau issue, silakan hubungi tim development.

---

**Happy Coding! 🚀**
