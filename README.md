# Backoffice Telfind

Backoffice (dashboard admin) untuk **Telfind – School Lost and Found**, aplikasi yang membantu warga sekolah melaporkan, mencari, dan mengelola informasi barang hilang maupun barang temuan.

Proyek ini adalah bagian MK3 (Pemrograman Web) dari proyek kolaborasi Telfind lintas mata pelajaran. Rancangan basis data mengacu pada ERD hasil normalisasi 3NF dari MK1.

**Link repository:** https://github.com/AvilaSavero/Backoffice-telfind.git

## Identitas Kelompok

Kelompok 6, Kelas XI PPLG 4, SMK Telkom Purwokerto

| No | Nama | Absen | Akun GitHub | Peran di MK3 |
| -- | ---- | ----- | ----------- | ------------ |
| 1 | Avila Savero Iman | 07 | @AvilaSaveros | Backend |
| 2 | Hafizh Aditya | 14 | @541251127-blip | ISI PERAN |
| 3 | Muhammad Ghazy Putra Fetrian | 17 | @TenshiiDevs | Frontend |
| 4 | Muhammad Hanif Rendraka Utomo | 18 | @Hanse021 | Backend |
| 5 | Vadel Rasendriya Syakieb | 28 | @ISI | ISI PERAN |

## Deskripsi Aplikasi

Backoffice Telfind digunakan admin atau petugas sekolah untuk mengelola data laporan barang hilang dan barang temuan beserta kategorinya. Data disimpan di PostgreSQL pada Supabase.

### Fitur

- **Login dan logout** menggunakan session. Semua halaman backoffice dilindungi middleware `admin`.
- **Dashboard** berisi ringkasan jumlah laporan, kategori, klaim, dan pengguna, serta laporan terbaru.
- **CRUD Kategori** (tabel pertama): tampil, tambah, ubah, hapus, dengan pencarian.
- **CRUD Laporan Barang** (tabel kedua): tampil, tambah, ubah, hapus. Daftar menampilkan **nama kategori** dan **nama pelapor** dari tabel relasinya, dan form memilih kategori dari **dropdown**.
- Validasi input di sisi server dan konfirmasi sebelum menghapus data.

## Tabel Fokus dan Relasi (sesuai ERD MK1)

| Tabel | Kolom |
| ----- | ----- |
| `kategori` | `id_kategori` (PK), `nama_kategori`, `deskripsi` |
| `laporan_barang` | `id_laporan` (PK), `id_user` (FK ke `users`), `id_kategori` (FK ke `kategori`), `jenis_laporan`, `nama_barang`, `deskripsi`, `lokasi`, `tanggal_kejadian`, `status`, `tanggal_lapor` |
| `users` | `id_user` (PK), `auth_user_id`, `username`, `nama`, `email`, `role`, `status_aktif` (dipakai untuk login) |

Relasi: satu kategori memiliki banyak laporan, dan satu pengguna dapat membuat banyak laporan.

## Penjelasan Perbedaan dari ERD

- **Password.** Pada ERD, tabel `users` memiliki kolom `password`. Pada implementasi ini autentikasi memakai **Supabase Auth**, sehingga password disimpan dan di-hash (bcrypt) oleh Supabase pada skema `auth.users`, bukan di tabel `public.users`. Karena itu tabel `public.users` memiliki kolom tambahan `auth_user_id` yang menghubungkan akun login dengan profil pengguna. Trigger `on_auth_user_created` membuat baris `public.users` secara otomatis saat akun baru dibuat.
- **Kolom teknis.** `tanggal_lapor` pada `laporan_barang` terisi otomatis oleh database (`now()`), dan kolom `status` bernilai awal `menunggu`. Tidak ada kolom `created_at` atau `updated_at` yang ditambahkan.
- **Migration tidak digunakan.** Seluruh tabel sudah dibuat di Supabase pada MK1, sehingga `php artisan migrate` tidak dijalankan.
- **Hak akses.** Hanya akun dengan `role = admin` yang dapat masuk ke backoffice.

## Akun Admin Demo

- Email: `ezicxcasper@gmail.com`
- Password: `tes123`

## Data Contoh

File `database/seed-data.sql` berisi data contoh realistis, sehingga tabel `kategori` dan `laporan_barang` masing-masing memiliki minimal 10 baris. Cara memakai: buka Supabase, pilih **SQL Editor**, tempel isi file, lalu **Run**. File aman dijalankan ulang karena tidak menggandakan data yang sudah ada.

## Teknologi

- PHP dan Laravel (Blade)
- Supabase (PostgreSQL dan Supabase Auth)
- Desain antarmuka dirancang di Figma

## Cara Instalasi dan Menjalankan

Prasyarat: PHP dengan ekstensi `pdo_pgsql` dan `pgsql` aktif, serta Composer.

1. Clone repository:

   ```bash
   git clone https://github.com/ISI_USERNAME_GITHUB/ISI_NAMA_REPO.git
   cd ISI_NAMA_REPO
   ```

2. Pasang dependensi:

   ```bash
   composer install
   ```

3. Salin file environment dan buat app key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. Isi koneksi Supabase (Session pooler) di file `.env`:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=isi_host_pooler_supabase
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=isi_user_supabase
   DB_PASSWORD=isi_password_database

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync

   SUPABASE_URL=isi_project_url_supabase
   SUPABASE_KEY=isi_publishable_key_supabase
   ```

5. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` lalu login dengan akun admin demo.

**Catatan:** jangan menjalankan `php artisan migrate`.

## Struktur Singkat

- `app/Models` : model Eloquent (`Kategori`, `Laporan`, `Pengguna`)
- `app/Http/Controllers` : `AuthController`, `DashboardController`, `KategoriController`, `LaporanController`
- `app/Http/Middleware/AdminAuth.php` : middleware pelindung halaman admin
- `resources/views` : tampilan Blade
- `routes/web.php` : daftar route
- `database/seed-data.sql` : data contoh
- `uji-koneksi/` : uji koneksi awal ke Supabase menggunakan HTML dan JavaScript

## Catatan

File `.env`, folder `vendor`, dan `node_modules` tidak disertakan di repository sesuai ketentuan tugas.