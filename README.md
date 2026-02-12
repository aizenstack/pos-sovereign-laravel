# 🛒 Aplikasi Point of Sales (POS) Laravel

Aplikasi Kasir (POS) modern berbasis web yang dibangun menggunakan **Laravel 11** dan **Tailwind CSS**. Proyek ini dirancang agar mudah digunakan, responsif, dan siap untuk deployment cloud (Vercel + TiDB).

---

## 📋 Fitur Utama

### 1. **Role-Based Access Control (Hak Akses)**

- **Administrator**: Akses penuh ke seluruh fitur (Kelola User, Kelola Produk, Laporan, Transaksi).
- **Petugas**: Akses terbatas hanya untuk Transaksi Kasir, Melihat Produk, dan Laporan.

### 2. **Point of Sale (Kasir)**

- **Transaksi Cepat**: Cari produk real-time, tambah ke keranjang dengan mudah.
- **Quick Payment**: Tombol pembayaran cepat (10k, 20k, 50k, 100k, Uang Pas).
- **Kalkulasi Otomatis**: Menghitung total, pajak (PPN 10%), dan kembalian secara otomatis.
- **Struk Digital**: Opsi untuk mencetak struk transaksi.

### 3. **Manajemen Produk**

- CRUD (Create, Read, Update, Delete) Produk.
- Manajemen stok dan harga.
- Visualisasi indikator stok (Aman/Menipis).

### 4. **Laporan & Analitik**

- Laporan penjualan harian.
- Ringkasan total transaksi, total pendapatan, dan item terjual di Dashboard.

---

## 🛠️ Tools & Teknologi yang Digunakan

- **Backend Framework**: Laravel 11 (PHP 8.2+)
- **Frontend Styling**: Tailwind CSS (Utility-first framework)
- **Database**:
  - **Lokal**: MySQL / MariaDB
  - **Produksi**: TiDB Cloud (Serverless MySQL)
- **Deployment**: Vercel (Serverless Function untuk PHP)
- **Versi Kontrol**: Git

---

## ⚙️ Cara Instalasi (Copy & Setup)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal Anda:

### 1. Clone Repository

Salin source code ke komputer Anda:

```bash
git clone https://github.com/username-anda/laravel-point-of-sales.git
cd laravel-point-of-sales
```

### 2. Install Dependencies

Pastikan Anda memiliki [Composer](https://getcomposer.org/) dan [Node.js](https://nodejs.org/) terinstall.

```bash
# Install library PHP
composer install

# Install library Frontend & Build Assets
npm install
npm run build
```

### 3. Konfigurasi Environment (.env)

Salin file konfigurasi contoh:

```bash
cp .env.example .env
```

Buka file `.env` dan sesuaikan koneksi database lokal Anda:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```

Lalu generate App Key:

```bash
php artisan key:generate
```

### 4. Migrasi Database & Seeding

Buat tabel dan isi data awal (Akun default):

```bash
php artisan migrate --seed
```

### 5. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses: `http://localhost:8000`

---

## ☁️ Deployment ke Vercel

Proyek ini sudah dikonfigurasi untuk Vercel (`vercel.json` & `api/index.php`).
Saat mendploy ke Vercel, pastikan Anda menambahkan **Environment Variables** dari file konfigurasi produksi (hubungkan ke TiDB Cloud).

---

## 🔐 Akun Default

Gunakan akun berikut untuk login pertama kali:

| Role              | Username  | Password      |
|-------------------|-----------|---------------|
| **Administrator** | `admin`   | `admin#123`   |
| **Petugas**       | `petugas` | `petugas#123` |

---
*Dibuat dengan ❤️ menggunakan Laravel.*
**Created by [Aizen | aizenstack](https://github.com/aizenstack)**
