# ForumSiswa — Project Laravel

Struktur project ini sudah berisi:
- **Migration** (7 tabel sesuai ERD): users (dimodifikasi), communities, community_user, posts, comments, likes, reports
- **Model**: User, Community, Post, Comment, Like, Report (lengkap dengan relasi Eloquent)
- **Controller**: CommunityController, PostController, CommentController, LikeController, ReportController
- **Routes** dasar di `routes/web.php`

## Cara menjalankan pertama kali

1. Ekstrak/buka folder ini, lalu buka terminal di dalamnya.
2. Install dependency PHP (butuh koneksi internet & Composer terpasang):
   ```
   composer install
   ```
3. Salin file environment:
   ```
   cp .env.example .env
   ```
   (di Windows: `copy .env.example .env`)
4. Generate application key:
   ```
   php artisan key:generate
   ```
5. Database sudah diset ke **SQLite** secara default (file `database/database.sqlite` sudah disiapkan kosong) — tidak perlu setup MySQL/XAMPP dulu kalau cuma mau coba cepat. Kalau mau pakai MySQL (Laragon/XAMPP), edit `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=forumsiswa
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   lalu buat database `forumsiswa` di phpMyAdmin/HeidiSQL dulu.
6. Jalankan migration:
   ```
   php artisan migrate
   ```
7. Jalankan server:
   ```
   php artisan serve
   ```
   Buka `http://localhost:8000`

## Yang masih perlu dikerjakan (poin bonus lain di soal)

- [ ] **Blade** — bikin view untuk tiap halaman (acuan: 14 halaman & isinya sudah didiskusikan sebelumnya, dan wireframe/mockup HTML sudah ada)
- [ ] **Authentication** — login & register (bisa install Laravel Breeze: `composer require laravel/breeze --dev` lalu `php artisan breeze:install blade`, lalu sesuaikan field NIS & username)
- [ ] **Authorization** — buat middleware `role` yang dirujuk di `routes/web.php` (belum dibuat filenya, baru dipanggil)
- [ ] **Seeder** — data dummy untuk users, communities, posts, dst
- [ ] **CRUD Data Master** — komunitas sudah ada di CommunityController, tinggal dibuatkan view-nya

Kalau lanjut di Antigravity atau IDE lain, bagian-bagian di atas itu tempat yang paling masuk akal untuk agent-nya mulai bekerja — controller dan model sebagai acuan sudah tersedia.
