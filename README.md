# Tugas Register dan Login User

Project ini dibuat untuk menjawab soal pembuatan aplikasi register, login, dan CMS user sederhana menggunakan Laravel. Implementasi dibuat manual tanpa library CMS generator, dengan Ajax request untuk proses create, update, delete, dan login.

## Lokasi Project

Project Laravel berada di folder:

```bash
cms-users
```

## Teknologi

- Laravel 12
- PHP 8.2
- Bootstrap SB Admin 2
- jQuery
- jQuery DataTables server-side
- Database SQLite/MySQL sesuai konfigurasi `.env`

## Akun Login Seeder

Seeder sudah menyediakan user awal:

| Email | Password |
| --- | --- |
| `admin@sttnf.ac.id` | `password` |

File seeder:
- [database/seeders/UserSeeder.php](cms-users/database/seeders/UserSeeder.php)
- [database/seeders/DatabaseSeeder.php](cms-users/database/seeders/DatabaseSeeder.php)

## Cara Menjalankan

Masuk ke folder project:

```bash
cd cms-users
```

Install dependency:

```bash
composer install
```

Siapkan env:

```bash
cp .env.example .env
php artisan key:generate
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Buat storage link untuk image profile:

```bash
php artisan storage:link
```

Jalankan server:

```bash
php artisan serve
```

Buka halaman:

- Login: `http://127.0.0.1:8000/login`
- CMS User: `http://127.0.0.1:8000/users`

## Mapping Jawaban Soal

| Poin Soal | Implementasi | File |
| --- | --- | --- |
| Migration dan model user | Menambah kolom `profile_image`, email unique, password hashed dari model Laravel | [migration users](cms-users/database/migrations/0001_01_01_000000_create_users_table.php), [migration profile image](cms-users/database/migrations/2026_05_04_144700_add_profile_image_to_users_table.php), [User.php](cms-users/app/Models/User.php) |
| Membuat user | Create user lewat modal dan Ajax, validasi email unique, nama, password, dan image profile | [UserController.php](cms-users/app/Http/Controllers/UserController.php), [users/index.blade.php](cms-users/resources/views/users/index.blade.php) |
| List user | List email, nama, dan image 200px x 200px menggunakan jQuery DataTables server-side pagination 10 data | [UserController.php](cms-users/app/Http/Controllers/UserController.php), [users/index.blade.php](cms-users/resources/views/users/index.blade.php) |
| Hapus user | Delete user lewat Ajax dari tombol di DataTable | [UserController.php](cms-users/app/Http/Controllers/UserController.php), [users/index.blade.php](cms-users/resources/views/users/index.blade.php) |
| Edit user | Update nama, email, password opsional, dan image profile lewat Ajax | [UserController.php](cms-users/app/Http/Controllers/UserController.php), [users/index.blade.php](cms-users/resources/views/users/index.blade.php) |
| Login user | Login dengan email dan password lewat Ajax, sukses redirect ke list user, gagal tampil pesan error | [AuthController.php](cms-users/app/Http/Controllers/AuthController.php), [login.blade.php](cms-users/resources/views/auth/login.blade.php) |
| Template Laravel | Template dashboard dipindahkan ke Blade layout, partial, dan halaman `@extends` | [layouts/dashboard.blade.php](cms-users/resources/views/layouts/dashboard.blade.php), [layouts/auth.blade.php](cms-users/resources/views/layouts/auth.blade.php) |
| Route aplikasi | Route login, logout, CMS user, dan endpoint CRUD Ajax | [routes/web.php](cms-users/routes/web.php) |
| Test fitur | Test login, DataTable, create, update, dan delete user | [LoginTest.php](cms-users/tests/Feature/Auth/LoginTest.php), [UserCrudTest.php](cms-users/tests/Feature/UserCrudTest.php) |

## Route Utama

| Method | URL | Keterangan |
| --- | --- | --- |
| GET | `/login` | Halaman login |
| POST | `/login` | Proses login Ajax |
| POST | `/logout` | Proses logout Ajax |
| GET | `/users` | Halaman CMS user |
| GET | `/users/data` | DataTable server-side |
| POST | `/users` | Tambah user Ajax |
| GET | `/users/{user}` | Detail user untuk edit |
| PUT | `/users/{user}` | Update user Ajax |
| DELETE | `/users/{user}` | Hapus user Ajax |

## Validasi

Test bisa dijalankan dengan:

```bash
php artisan test
```

Hasil terakhir saat pengerjaan:

```text
Tests: 9 passed
```

## Catatan

- Semua proses create, update, delete, dan login menggunakan Ajax request.
- Form tidak menggunakan submit biasa.
- Image profile disimpan di `storage/app/public/profile-images`.
- Image user ditampilkan ukuran `200px x 200px`.
- Pagination DataTable dibuat per 10 data dan memakai server-side response.
