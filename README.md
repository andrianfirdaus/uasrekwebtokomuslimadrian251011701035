# Aplikasi Web CRUD Koleksi Fashion (UAS Rekayasa Web - NIM Belakang 5)

Aplikasi web ini dibangun menggunakan **Laravel 12** dan **Bootstrap 5** sesuai ketentuan soal UAS Praktikum Rekayasa Web (Kategori NIM Akhir 5: **Data Koleksi Fashion**).

## Fitur Utama
1. **Halaman Publik (Frontend):** Dapat diakses tanpa login (`/`) untuk melihat katalog koleksi fashion secara responsif dan menarik.
2. **Autentikasi Manual (Tanpa Starter Kit):** Login menggunakan tabel `users` dengan kolom `username` dan `password`.
3. **Backend Dashboard & CRUD Lengkap:** Mengelola **Data Koleksi Fashion** (`id_fashion`, `gambar`, `nama_item`, `ukuran`, `warna`, `brand`) dilengkapi **DataTables**, upload gambar, serta validasi input.
4. **Export Laporan PDF:** Mencetak laporan data koleksi fashion ke dalam format PDF menggunakan `barryvdh/laravel-dompdf`.

---

## Cara Instalasi di Komputer Lokal (Laragon / XAMPP)

Karena file ini berisi seluruh source code aplikasi (`app`, `routes`, `database`, `resources`, `public`), ikuti langkah berikut untuk menjalankannya bersama folder `vendor` Laravel 12:

### Langkah 1: Buat Project Laravel 12 Baru
Buka terminal (CMD / Git Bash / Terminal VS Code) di direktori `C:\laragon\www` atau `C:\xampp\htdocs`, lalu jalankan:
```bash
composer create-project laravel/laravel crud_uas_nim
cd crud_uas_nim
```

### Langkah 2: Install Library Export PDF (DomPDF)
Jalankan perintah berikut di dalam folder `crud_uas_nim`:
```bash
composer require barryvdh/laravel-dompdf
```

### Langkah 3: Salin (Replace) File Source Code
Ekstrak file ZIP ini, lalu salin semua folder & file di dalamnya (`app`, `database`, `public`, `resources`, `routes`, `.env.example`, dll.) ke dalam folder project `crud_uas_nim` Anda (pilih **Replace / Timpa** jika diminta).

### Langkah 4: Konfigurasi Database & Environment
1. Buat database baru di phpMyAdmin / HeidiSQL dengan nama:
   **`db_uas_nim`**
2. Salin `.env.example` menjadi `.env` (atau sesuaikan pengaturan database di `.env`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_nim
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Generate application key dan buat symbolic link storage untuk upload gambar:
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```

### Langkah 5: Jalankan Migrasi & Seeder
Jalankan perintah berikut untuk membuat tabel `users` dan `fashions` sekaligus mengisi akun admin dan data contoh:
```bash
php artisan migrate:fresh --seed
```

### Langkah 6: Jalankan Server
```bash
php artisan serve
```
Buka browser dan akses: `http://127.0.0.1:8000`

---

## Akun Login Default (Seeder)
* **Username:** `admin`
* **Password:** `admin123`
