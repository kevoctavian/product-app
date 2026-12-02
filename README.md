# Aplikasi Manajemen Produk

Aplikasi sederhana untuk mengelola data produk, dibuat sebagai bagian dari Technical Test Web Development (Aksesmu). Aplikasi ini memiliki fitur CRUD (Create, Read, Update, Delete) lengkap dengan validasi, konfirmasi hapus, dan tampilan responsif menggunakan Blade dan Tailwind CSS.

## Fitur

- Daftar produk dalam bentuk tabel dengan pagination
- Tambah produk dengan validasi form
- Edit data produk
- Hapus produk dengan konfirmasi
- Seeder berisi 6 contoh produk

## Teknologi

- Laravel 12
- Blade Template
- Tailwind CSS (melalui Vite)
- PostgreSQL

## Prasyarat

Pastikan sudah terpasang:

- PHP 8.2 atau lebih baru, dengan ekstensi database yang dipakai (`pdo_pgsql` untuk PostgreSQL atau `pdo_mysql` untuk MySQL)
- Composer
- Node.js dan npm
- PostgreSQL

## Langkah Instalasi

1. Clone repository dan masuk ke foldernya:

   ```bash
   git clone <url-repository>
   cd <nama-folder>
   ```

2. Install dependency PHP:

   ```bash
   composer install
   ```

3. Salin file environment:

   ```bash
   cp .env.example .env
   ```

   Pada Command Prompt Windows, gunakan `copy .env.example .env`.

4. Buat application key:

   ```bash
   php artisan key:generate
   ```

5. Buat database kosong (misalnya `product_app`), lalu atur koneksi di file `.env`. Contoh untuk PostgreSQL:

   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=product_app
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda
   ```

   Untuk MySQL, ganti `DB_CONNECTION=mysql` dan `DB_PORT=3306`.

6. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate --seed
   ```

7. Install dependency frontend dan jalankan Vite:

   ```bash
   npm install
   npm run dev
   ```

8. Pada terminal lain, jalankan server Laravel:

   ```bash
   php artisan serve
   ```

9. Buka `http://127.0.0.1:8000` di browser.

## Struktur File Utama

| File | Fungsi |
|---|---|
| `database/migrations/*_create_products_table.php` | Struktur tabel `products` |
| `app/Models/Product.php` | Model Eloquent |
| `app/Http/Requests/ProductRequest.php` | Aturan validasi |
| `app/Http/Controllers/ProductController.php` | Logika CRUD |
| `routes/web.php` | Definisi route |
| `database/seeders/ProductSeeder.php` | Data contoh |
| `resources/views/products/` | Tampilan Blade |

## Struktur Tabel `products`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key, auto increment |
| `name` | string(100) | Wajib diisi |
| `description` | text | Opsional |
| `price` | decimal(10,2) | Wajib diisi |
| `stock` | unsigned integer | Default 0 |
| `created_at`, `updated_at` | timestamp | Diisi otomatis |

## Catatan

Menjalankan ulang data contoh dari awal:

```bash
php artisan migrate:fresh --seed
```

Perintah tersebut menghapus semua tabel dan data, lalu membuatnya kembali.