# Basis Data — Sistem Informasi Penjualan Restoran Kebon Sirih 1958

Repository ini berisi implementasi project mata kuliah **Basis Data** berupa aplikasi web manajemen operasional dan transaksi penjualan untuk **Restoran Kebon Sirih 1958** yang dibangun menggunakan **PHP Native** dan **MySQL**.

Aplikasi ini mencakup pengelolaan master data (**Menu** & **Petugas**), pencatatan transaksi **Nota Penjualan**, serta penerapan operasi basis data (**DDL**, **DML**, dan **TCL**).

---

## ✨ Fitur Utama

- **Autentikasi & Manajemen Sesi:** Halaman `login.php` dan `logout.php` untuk membatasi akses ke halaman internal.
- **Dashboard:** Halaman utama (`dashboard.php`) sebagai pusat navigasi ke seluruh modul.
- **CRUD Master Data:**
  - **Menu** (`Menu/`): Pengelolaan data daftar menu dan harga.
  - **Petugas** (`Petugas/`): Pengelolaan data petugas/kasir.
- **Transaksi Nota Penjualan** (`Nota/`): Pencatatan transaksi penjualan dan pengelolaan nota.
- **Informasi Lokasi:** Halaman lokasi restoran (`lokasi.php`).
- **Database SQL:** Dilengkapi file `kebonsirih.sql` yang siap di-import ke phpMyAdmin.

---

## 🛠️ Tech Stack

- **Bahasa Pemrograman:** PHP (Native)
- **Frontend:** HTML5, CSS3, JavaScript
- **Database:** MySQL (via XAMPP / phpMyAdmin)
- **Web Server Lokal:** Apache (XAMPP)

---

## 📁 Struktur Folder & File

- `Menu/` — Modul pengelolaan data menu
- `Nota/` — Modul transaksi nota penjualan
- `Petugas/` — Modul pengelolaan data petugas
- `dashboard.php` — Halaman utama setelah login
- `index.php` — Halaman awal aplikasi
- `koneksi.php` — Konfigurasi koneksi ke database MySQL
- `login.php` & `logout.php` — Sistem autentikasi pengguna
- `lokasi.php` — Informasi lokasi restoran
- `kebonsirih.sql` — File export struktur dan data database

---

## ⚙️ Cara Menjalankan Secara Lokal

1. **Clone repository ini** ke dalam folder `htdocs` XAMPP kamu:
   ```bash
   cd C:\xampp\htdocs
   git clone [https://github.com/Hezekiel1101/Basis-Data.git](https://github.com/Hezekiel1101/Basis-Data.git)
