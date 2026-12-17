# SeminarKu - Manajemen Event dan Tiket Seminar

Proyek: `uas_rekayasaweb_251011700913`
Tema: digit terakhir NIM = 3, yaitu SeminarKu (Manajemen Event dan Tiket Seminar).

## Deskripsi

Aplikasi web berbasis Laravel untuk mengelola event seminar. Panitia (admin) membuat event dan kategori, memverifikasi pembayaran, dan mengonfirmasi pendaftaran. Peserta mendaftar event, mengunggah bukti pembayaran, dan memperoleh kode tiket unik.

## Fitur

- Registrasi, login, logout, redirect dashboard sesuai role (admin dan peserta)
- Otorisasi role dengan middleware kustom `role`, Policy, dan respons 403
- CRUD Event dan Kategori Event (pagination dan pencarian)
- Pendaftaran peserta dengan aturan bisnis di `App\Services\PendaftaranService`
- Upload bukti pembayaran (JPG, PNG, PDF, maksimal 2 MB) ke disk privat
- RESTful API `/api/v1` dengan Laravel Sanctum, API Resource, format JSON konsisten
- Dashboard Blade yang memanggil API lewat `fetch` dengan indikator loading dan penanganan galat
- Automated test (PHPUnit) dan koleksi Postman

## Aturan Bisnis

| Aturan | Implementasi |
|---|---|
| Kuota event dibatasi | `Event::sisaKuota()`, pengecekan di `PendaftaranService::daftar()` |
| Kode tiket unik otomatis | `PendaftaranService::buatKodeTiket()`, format `SMK-2026-XXXXXX`, kolom `kode_tiket` unique |
| Pendaftaran tutup otomatis saat kuota penuh atau tanggal lewat | `Event::alasanTutup()` dan `pendaftaranDibuka()` dihitung dinamis dari kuota dan tanggal, sehingga tidak perlu cron |
| Pendaftar ganda pada event sama ditolak | Pengecekan di service dan unique index `(event_id, peserta_id)` |
| Anti pendaftaran bersamaan | `DB::transaction` dengan `lockForUpdate()` pada baris event |

Pendaftaran yang dibatalkan admin berstatus `batal` dan tidak menghitung kuota. Peserta yang membatalkan sendiri menghapus pendaftarannya, sehingga dapat mendaftar lagi.

## Instalasi

Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB, Git.

```
composer create-project laravel/laravel uas_rekayasaweb_251011700913
cd uas_rekayasaweb_251011700913
php artisan install:api --without-migration-prompt
```

Salin seluruh isi folder `files/` ke akar proyek (timpa file yang sudah ada), hapus `tests/Feature/ExampleTest.php`, lalu atur `.env`:

```
APP_NAME=SeminarKu
APP_LOCALE=id
APP_FAKER_LOCALE=id_ID
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uas_rekayasaweb_251011700913
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong dengan nama tersebut, kemudian:

```
php artisan migrate:fresh --seed
php artisan serve
```

Cara cepat: jalankan `bash setup.sh` (butuh Git Bash di Windows).

## Akun Uji

| Role | Email | Kata sandi |
|---|---|---|
| Admin | admin@seminarku.test | password |
| Peserta | peserta@seminarku.test | password |
| Peserta lain | peserta2@seminarku.test sampai peserta12@seminarku.test | password |

## Menjalankan Test

```
php artisan test
```

Test memakai SQLite in-memory (bawaan `phpunit.xml`), pastikan ekstensi `pdo_sqlite` aktif. Cakupan: login dan registrasi, otorisasi role, CRUD, endpoint API, aturan bisnis pendaftaran, dan upload pembayaran.

## Struktur Penting

| Lokasi | Isi |
|---|---|
| `database/migrations` | 5 tabel tema ditambah kolom `role` pada `users` |
| `database/seeders`, `database/factories` | Data admin, 12 peserta, kategori, event, pendaftaran |
| `app/Models` | Model dengan `$fillable` dan relasi (hasMany, belongsTo, belongsToMany, hasManyThrough) |
| `app/Services/PendaftaranService.php` | Logika bisnis pendaftaran |
| `app/Http/Middleware/CheckRole.php` | Middleware role |
| `app/Policies` | Hak akses pendaftaran dan unduh bukti |
| `app/Http/Requests` | Form Request dengan pesan Bahasa Indonesia |
| `routes/api.php` | Endpoint `/api/v1` |
| `docs/erd.png` | ERD |
| `docs/postman_collection.json` | Koleksi Postman (16 request dengan contoh respons) |

## Analisis Keamanan

| Ancaman | Mitigasi | Letak kode |
|---|---|---|
| CSRF | Semua form memakai `@csrf`; request `POST/PUT/PATCH/DELETE` web diverifikasi middleware CSRF bawaan | `resources/views/**` (setiap `<form>`) |
| XSS | Seluruh output memakai `{{ }}` (ter-escape). Pada JavaScript dashboard, data API dimasukkan lewat `textContent`, bukan `innerHTML` | `resources/views/**`, `partials/api-client.blade.php` |
| SQL Injection | Semua query lewat Eloquent atau Query Builder yang berparameter, termasuk pencarian `LIKE` | `Event::scopeCari`, `Admin\PendaftaranController::index` |
| Mass assignment | Setiap model memiliki `$fillable`; kolom `role` sengaja tidak masuk `$fillable` dan diisi eksplisit di server | `app/Models/*`, `AuthController::register` |
| Brute force login | `throttle:5,1` pada login web dan API | `routes/web.php`, `routes/api.php` |
| Penyimpanan kata sandi | Cast `hashed` pada model User | `app/Models/User.php` |
| Akses tidak sah | Middleware `role`, Policy, dan respons 403 | `CheckRole`, `PendaftaranPolicy`, `PembayaranPolicy` |
| Upload berbahaya | Validasi `mimes` dan `max:2048`, nama berkas UUID, disimpan di disk privat (`storage/app/private`) dan hanya diunduh lewat controller yang dicek Policy | `PembayaranRequest`, `PembayaranController` |
| Session fixation | `session()->regenerate()` setelah login dan registrasi, `invalidate()` saat logout | `AuthController` |

## Catatan Debugging

Bagian ini berisi contoh pola temuan yang relevan dengan aplikasi ini. Saat ujian sebenarnya, isi dengan temuan Anda sendiri dari log atau Debugbar.

| No | Gejala | Penyebab | Perbaikan |
|---|---|---|---|
| 1 | Halaman daftar event lambat, jumlah query bertambah sesuai jumlah baris | N+1: kolom "terisi" menghitung pendaftaran per event, dan kategori dimuat per baris | `with('kategori')` dan scope `denganTerisi()` (`withCount`) pada `Event` |
| 2 | Kuota terlampaui saat dua peserta mendaftar bersamaan | Pengecekan kuota dan penyimpanan tidak atomik | `DB::transaction` dengan `lockForUpdate()` di `PendaftaranService` |
| 3 | Pendaftar ganda lolos lewat dua klik cepat | Hanya validasi di sisi aplikasi | Unique index `(event_id, peserta_id)` pada migration |
| 4 | Peserta bisa mengirim `role=admin` saat registrasi | Mass assignment pada kolom role | Hapus `role` dari `$fillable`, isi eksplisit di controller (diuji di `AuthTest`) |
| 5 | Galat 500 saat mengunduh bukti yang berkasnya hilang | `Storage::download` pada path yang tidak ada | `abort_unless(Storage::exists(...), 404)` di `PembayaranController::download` |

## Deployment Produksi

Konfigurasi `.env` produksi:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda
```

Perintah rilis:

```
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Arahkan document root ke folder `public/`. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis web server. Untuk hosting gratis atau VPS, isi tautan atau domain aplikasi di sini setelah deploy: `(belum diisi)`.

## Git

Contoh pesan commit per tugas:

1. Tugas 1: migration, seeder, model Eloquent, dan ERD
2. Tugas 2: autentikasi, otorisasi role, dan pengamanan
3. Tugas 3: CRUD, Blade, validasi, upload, aturan bisnis
4. Tugas 4: RESTful API, dashboard terintegrasi, koleksi Postman
5. Tugas 5: automated test, README, dan konfigurasi produksi
