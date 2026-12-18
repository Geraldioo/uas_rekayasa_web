# SeminarKu - Manajemen Event dan Tiket Seminar

Proyek Ujian Akhir Semester Rekayasa Web, Program Studi Sistem Informasi S-1, Universitas Pamulang, Tahun Akademik 2026/2027.

| Keterangan | Isi |
|---|---|
| Nama proyek | `uas_rekayasaweb_251011700913` |
| NIM | 251011700913 |
| Digit terakhir NIM | 3 |
| Tema aplikasi | SeminarKu, Manajemen Event dan Tiket Seminar |
| Entitas utama | event, kategori_event, peserta, pendaftaran, pembayaran, ditambah users |
| Role pengguna | Admin (panitia) dan Peserta |
| Berkas unggahan | Bukti pembayaran (JPG, PNG, PDF, maksimal 2 MB) |
| Repositori | https://github.com/Geraldioo/uas_rekayasa_web |
| Tautan aplikasi | https://seminarku-rw.page.gd/ |

## Deskripsi Aplikasi

SeminarKu adalah aplikasi web berbasis Laravel 12 untuk mengelola event seminar dan penerbitan tiketnya. Panitia membuat kategori dan event, menetapkan harga serta kuota, memverifikasi bukti pembayaran, dan mengonfirmasi pendaftaran. Peserta mencari event, mendaftar, mengunggah bukti pembayaran, dan memperoleh kode tiket unik. Aplikasi juga menyediakan RESTful API berautentikasi token Sanctum yang dipakai oleh dashboard dan terdokumentasi dalam koleksi Postman.

## Daftar Fitur

**Autentikasi dan otorisasi**
- Registrasi peserta, login, dan logout
- Pengalihan ke dashboard sesuai role setelah login
- Pembatasan akses per role dengan middleware kustom `role` dan Policy, akses tidak sah menghasilkan respons 403
- Pembatasan percobaan login dengan throttle

**Modul admin**
- CRUD Event dan CRUD Kategori Event dengan resource controller, pencarian, dan pagination
- Daftar pendaftaran dengan pencarian dan filter status
- Konfirmasi dan pembatalan pendaftaran, verifikasi pembayaran otomatis saat konfirmasi
- Unduh bukti pembayaran peserta
- Dashboard ringkasan data yang memanggil API

**Modul peserta**
- Pencarian event berdasarkan kata kunci dan kategori
- Pendaftaran event dan penerbitan kode tiket
- Unggah dan penggantian bukti pembayaran, pembatalan pendaftaran
- Halaman tiket saya dan dashboard yang memanggil API

**API**
- Endpoint RESTful `/api/v1` dengan autentikasi token Sanctum
- API Resource dengan format JSON konsisten `success`, `message`, `data`
- Kode status HTTP 200, 201, 401, 403, 404, dan 422
- Filter dan pagination pada daftar event

**Tampilan**
- Layout induk Blade dengan navigasi dinamis sesuai role
- Partial pesan sukses dan kesalahan, komponen Blade untuk input, status, dan header halaman
- Tampilan responsif dan mode gelap

## Aturan Bisnis

| Aturan | Implementasi |
|---|---|
| Kuota event dibatasi | `Event::sisaKuota()` dan pengecekan di `App\Services\PendaftaranService::daftar()`. Pendaftaran berstatus `batal` tidak dihitung |
| Kode tiket unik dibuat otomatis | `PendaftaranService::buatKodeTiket()` menghasilkan format `SMK-2026-XXXXXX`, kolom `kode_tiket` memiliki unique index |
| Pendaftaran ditutup otomatis saat kuota penuh atau tanggal event terlewat | `Event::alasanTutup()` dan `Event::pendaftaranDibuka()` dihitung dari kuota dan tanggal setiap kali diakses |
| Pendaftar ganda pada event yang sama ditolak | Pengecekan di service dan unique index `(event_id, peserta_id)` pada tabel `pendaftaran` |
| Pendaftaran bersamaan tidak melampaui kuota | `DB::transaction` dengan `lockForUpdate()` pada baris event |

## Teknologi

- PHP 8.2 atau lebih baru, Laravel 12
- MySQL atau MariaDB
- Laravel Sanctum untuk token API
- Blade, Bootstrap 5, dan Bootstrap Icons
- PHPUnit untuk pengujian otomatis

## Struktur Basis Data

ERD tersimpan pada `docs/erd.png`.

| Tabel | Kolom utama | Relasi |
|---|---|---|
| `users` | id, name, email (unique), password, role (admin, peserta) | satu ke satu dengan `peserta` |
| `kategori_event` | id, nama (unique), deskripsi | satu kategori memiliki banyak event |
| `event` | id, kategori_event_id, judul, deskripsi, lokasi, tanggal_event, harga, kuota, status | milik satu kategori, memiliki banyak pendaftaran |
| `peserta` | id, user_id (unique), nama, no_hp, instansi | milik satu user, memiliki banyak pendaftaran |
| `pendaftaran` | id, event_id, peserta_id, kode_tiket (unique), status | milik satu event dan satu peserta, memiliki satu pembayaran |
| `pembayaran` | id, pendaftaran_id (unique), jumlah, bukti_path, status, dibayar_at | milik satu pendaftaran |

Aksi `onDelete`: `event.kategori_event_id` RESTRICT, `pendaftaran.event_id` RESTRICT, `pendaftaran.peserta_id` CASCADE, `peserta.user_id` CASCADE, `pembayaran.pendaftaran_id` CASCADE.

Relasi Eloquent yang digunakan: `hasMany`, `belongsTo`, `hasOne`, `belongsToMany` (`Event::peserta()` dan `Peserta::events()` melalui tabel `pendaftaran`), dan `hasManyThrough` (`Event::pembayaran()`). Eager loading dipakai melalui `with()` dan scope `Event::denganTerisi()` (`withCount`).

## Langkah Instalasi

Prasyarat: PHP 8.2 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `fileinfo`), Composer, MySQL atau MariaDB, dan Git.

1. Kloning repositori dan masuk ke foldernya.

   ```
   git clone https://github.com/Geraldioo/uas_rekayasa_web.git
   cd uas_rekayasa_web
   ```

2. Pasang dependensi.

   ```
   composer install
   ```

3. Salin berkas lingkungan dan bangkitkan kunci aplikasi.

   ```
   copy .env.example .env
   php artisan key:generate
   ```

4. Buat database kosong, misalnya `uas_rekayasaweb_251011700913`, lalu atur koneksi pada `.env`.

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

5. Jalankan migration dan seeder.

   ```
   php artisan migrate:fresh --seed
   ```

6. Jalankan aplikasi.

   ```
   php artisan serve
   ```

   Aplikasi dapat dibuka pada `http://127.0.0.1:8000`.

## Akun Uji

Seluruh akun memakai kata sandi `password`.

| Role | Email | Kata sandi |
|---|---|---|
| Admin | admin@seminarku.test | password |
| Peserta | peserta@seminarku.test | password |
| Peserta | peserta2@seminarku.test sampai peserta12@seminarku.test | password |

Data seeder terdiri dari 1 admin, 12 peserta, 5 kategori, 9 event (termasuk satu event berkuota 3 dan satu event yang tanggalnya sudah terlewat), serta pendaftaran contoh.

## Dokumentasi API

Prefiks `/api/v1`. Seluruh respons berformat `{ "success": true|false, "message": "...", "data": ... }`. Autentikasi memakai header `Authorization: Bearer <token>` dari endpoint login.

| Metode | Endpoint | Role | Keterangan | Status sukses |
|---|---|---|---|---|
| POST | `/login` | publik | Mengembalikan token Sanctum | 200 |
| POST | `/logout` | semua | Mencabut token aktif | 200 |
| GET | `/events` | semua | Daftar event, parameter `q`, `kategori_event_id`, `status`, `mendatang`, `per_page`, `page` | 200 |
| GET | `/events/{id}` | semua | Detail event | 200 |
| POST | `/events` | admin | Menambah event | 201 |
| PUT | `/events/{id}` | admin | Mengubah event | 200 |
| DELETE | `/events/{id}` | admin | Menghapus event yang belum memiliki pendaftar | 200 |
| POST | `/events/{id}/daftar` | peserta | Endpoint aturan bisnis, mendaftar ke event | 201 |
| GET | `/pendaftaran` | semua | Pendaftaran milik sendiri (peserta) atau seluruhnya (admin) | 200 |
| GET | `/ringkasan` | admin | Ringkasan jumlah event, peserta, dan pendaftaran | 200 |

Kode kesalahan: 401 tanpa token atau token tidak valid, 403 role tidak berhak, 404 data tidak ditemukan, 422 validasi gagal atau aturan bisnis dilanggar.

Koleksi Postman berisi 16 request beserta contoh respons dan tersimpan pada `docs/postman_collection.json`. Variabel koleksi: `baseUrl`, `tokenAdmin`, `tokenPeserta`, dan `eventId`. Token tersimpan otomatis setelah request login dijalankan.

## Pengujian

```
php artisan test
```

Pengujian memakai `RefreshDatabase` dan seluruhnya lulus (50 test).

| Berkas test | Cakupan |
|---|---|
| `AuthTest` | Login admin dan peserta, kata sandi salah, throttle login, registrasi, pencegahan role admin saat registrasi, logout |
| `RoleAuthorizationTest` | Tamu dialihkan ke login, akses lintas role menghasilkan 403, akses role yang berhak |
| `CrudTest` | CRUD event dan kategori, validasi berbahasa Indonesia, pencarian dan pagination, batas kuota saat diubah |
| `AturanPendaftaranTest` | Kuota penuh, pendaftar ganda, tanggal terlewat, event ditutup, kode tiket unik, konfirmasi admin |
| `PembayaranTest` | Upload ke disk privat, penghapusan berkas lama, batas ukuran dan jenis berkas, akses unduh pemilik dan admin |
| `ApiTest` | Login API, 401, 403, 404, 422, CRUD event, endpoint pendaftaran, ringkasan |

## Analisis Keamanan

### Ringkasan kontrol

| Kontrol | Penerapan | Letak kode |
|---|---|---|
| Token CSRF | `@csrf` pada seluruh form, diverifikasi middleware CSRF bawaan grup `web` | `resources/views/**` (setiap tag `<form>`) |
| Hash kata sandi | Cast `hashed` pada atribut `password` | `app/Models/User.php`, method `casts()` |
| Perlindungan mass assignment | `$fillable` pada seluruh model, kolom `role` tidak termasuk dan diisi eksplisit di server | `app/Models/*`, `AuthController::register()` |
| Escape output Blade | Seluruh output memakai `{{ }}` | `resources/views/**` |
| Query berparameter | Eloquent dan Query Builder | `Event::scopeCari()`, `Admin\PendaftaranController::index()` |
| Pembatasan percobaan login | Middleware `throttle:5,1` pada login web dan API | `routes/web.php`, `routes/api.php` |

### Analisis XSS (Cross-Site Scripting)

- **Ancaman:** penyerang menyisipkan skrip pada kolom yang tampil ke pengguna lain, misalnya judul atau deskripsi event, nama peserta, atau instansi, lalu skrip berjalan di peramban korban.
- **Mitigasi pada Blade:** seluruh data dinamis ditampilkan dengan sintaks `{{ }}` yang memanggil `htmlspecialchars`, sehingga tag HTML menjadi teks biasa. Tidak ada penggunaan `{!! !!}` pada data dari pengguna. Contoh: `resources/views/admin/events/index.blade.php` (`{{ $event->judul }}`), `resources/views/peserta/events/show.blade.php` (`{{ $event->deskripsi }}`), dan `resources/views/admin/pendaftaran/index.blade.php` (`{{ $p->peserta->nama }}`).
- **Mitigasi pada JavaScript:** dashboard membangun tabel dari respons API dengan `textContent` dan `createElement`, bukan `innerHTML` yang berisi data. Lihat fungsi `el()`, `pill()`, `meter()`, dan `buatBaris()` pada `resources/views/partials/api-client.blade.php` serta `resources/views/partials/api-events.blade.php`.
- **Mitigasi tambahan:** token API pada halaman dibuat dengan `@json($apiToken)` sehingga ter-encode aman.

### Analisis CSRF (Cross-Site Request Forgery)

- **Ancaman:** situs lain memaksa peramban pengguna yang sedang login mengirim request yang mengubah data, misalnya menghapus event atau membatalkan pendaftaran.
- **Mitigasi:** setiap form yang mengubah data memakai `@csrf`, dan method selain POST memakai `@method('PUT')`, `@method('PATCH')`, atau `@method('DELETE')`. Middleware CSRF bawaan Laravel pada grup `web` menolak request tanpa token yang cocok (419). Contoh: form hapus pada `resources/views/admin/events/index.blade.php`, form konfirmasi pada `resources/views/admin/pendaftaran/index.blade.php`, dan form logout pada `resources/views/layouts/app.blade.php`.
- **Rute API:** endpoint `/api/v1` tidak memakai cookie sesi, melainkan token `Bearer` Sanctum pada header `Authorization`, sehingga tidak rentan terhadap CSRF berbasis cookie.
- **Sesi:** `session()->regenerate()` dipanggil setelah login dan registrasi, serta `session()->invalidate()` dan `regenerateToken()` saat logout, pada `app/Http/Controllers/AuthController.php`.

### Analisis SQL Injection

- **Ancaman:** masukan pengguna disisipkan langsung ke string SQL sehingga mengubah makna query, misalnya lewat kolom pencarian `q`, filter `status`, atau `kategori_event_id`.
- **Mitigasi:** seluruh akses basis data memakai Eloquent atau Query Builder yang mengikat parameter (prepared statement). Tidak ada `DB::raw` maupun `whereRaw` yang berisi masukan pengguna. Contoh:
  - Pencarian event: `Event::scopeCari()` pada `app/Models/Event.php` memakai `where('judul', 'like', '%'.$kata.'%')`, nilai `$kata` diikat sebagai parameter.
  - Pencarian pendaftaran: `Admin\PendaftaranController::index()` memakai `where`, `orWhereHas`, dan `where('status', ...)`.
  - Filter API: `Api\V1\EventController::index()` memakai `where('kategori_event_id', $request->integer(...))` dengan cast integer.
- **Validasi tambahan:** aturan `exists:kategori_event,id`, `in:buka,tutup`, dan `integer` pada `app/Http/Requests/EventRequest.php` memastikan nilai yang diterima sesuai tipe dan daftar yang diizinkan.

### Kontrol lain

- **Otorisasi:** `app/Http/Middleware/CheckRole.php` membatasi rute per role dan menghasilkan 403. `PendaftaranPolicy::kelola()` memastikan peserta hanya mengelola pendaftarannya sendiri, dan `PembayaranPolicy::download()` membatasi unduhan bukti pembayaran hanya untuk pemilik dan admin.
- **Upload berkas:** `PembayaranRequest` memvalidasi `mimes:jpg,jpeg,png,pdf` dan `max:2048`. Berkas diberi nama UUID, disimpan pada disk privat `local` (`storage/app/private/bukti-pembayaran`) yang tidak dapat diakses langsung dari web, dan hanya dapat diunduh melalui `PembayaranController::download()`. Berkas lama dihapus saat diganti atau saat pendaftaran dibatalkan.
- **Mass assignment pada role:** peran tidak dapat disetel dari form registrasi. Hal ini diuji pada `AuthTest::test_registrasi_tidak_dapat_menyetel_role_admin`.

## Dokumentasi Debugging

| No | Gejala | Penyebab | Perbaikan |
|---|---|---|---|
| 1 | Test `ApiTest > peserta tidak dapat menambah event` gagal. Status 403 sudah benar, tetapi isi respons berupa halaman debug (berisi `exception`, `file`, dan `trace`), bukan format `{success, message}` | `abort(403)` pada `CheckRole` melempar `HttpException`, sedangkan handler di `bootstrap/app.php` hanya menangkap `AccessDeniedHttpException`, yaitu jenis yang dilempar oleh Gate dan Policy. Handler tidak pernah terpanggil untuk kasus role | Handler diganti agar menangkap `HttpException` dan memeriksa `getStatusCode() === 403` untuk rute `api/*`. Test lulus dan seluruh respons 403 API berformat JSON konsisten |
| 2 | `Tests\Feature\ExampleTest` gagal dengan pesan `Expected response status code [200] but received 302` | Test bawaan Laravel membuka `/` dan mengharapkan status 200, sementara rute `/` pada aplikasi ini sengaja dialihkan ke dashboard atau halaman login | Test bawaan dihapus. Perilaku halaman awal diuji oleh `AuthTest` dan `RoleAuthorizationTest` |
| 3 | Lencana status (menunggu, terkonfirmasi, batal) pada mode gelap tampil abu-abu seragam, tidak berwarna sesuai status | Aturan `[data-bs-theme=dark] .pill` memiliki spesifisitas sama dengan aturan warna per status dan ditulis sesudahnya, sehingga menimpa seluruh variasi warna | Aturan warna dasar mode gelap dipindahkan ke sebelum aturan variasi status pada `resources/views/layouts/app.blade.php` |
| 4 | Saat persiapan deployment, `composer dump-autoload --no-dev --optimize=false` menampilkan galat `The "--optimize" option does not accept a value` | Opsi `--optimize` pada Composer tidak menerima nilai. Autoloader teroptimasi perlu dimatikan karena hosting gratis menolak berkas PHP di atas 1 MB, termasuk `autoload_classmap.php` yang besar | Optimasi dimatikan lewat konfigurasi dengan `composer config optimize-autoloader false`, kemudian `composer dump-autoload --no-dev` dijalankan |

## Konfigurasi Produksi dan Deployment

Aplikasi dideploy ke hosting gratis InfinityFree. Tautan aplikasi tercantum pada tabel di bagian atas dokumen ini.

### Konfigurasi `.env` produksi

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ISI-DOMAIN.infinityfreeapp.com

DB_CONNECTION=mysql
DB_HOST=sqlXXX.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_XXXXXXXX_seminarku
DB_USERNAME=if0_XXXXXXXX
DB_PASSWORD=******

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

`APP_DEBUG=false` memastikan detail galat tidak tampil kepada pengguna. Sesi dan cache memakai `file` serta antrean memakai `sync` karena hosting tidak menyediakan Redis maupun worker latar belakang.

### Langkah deployment

1. Persiapan lokal pada salinan proyek.

   ```
   composer install --no-dev
   composer config optimize-autoloader false
   composer dump-autoload --no-dev
   php artisan optimize:clear
   ```

2. Ekspor database lokal (struktur dan data) menjadi berkas SQL.

   ```
   mysqldump -u root uas_rekayasaweb_251011700913 > seminarku.sql
   ```

3. Buat database MySQL pada panel InfinityFree, lalu impor `seminarku.sql` melalui phpMyAdmin. Pada hosting ini perintah `php artisan migrate` dan `db:seed` tidak dapat dijalankan karena tidak ada akses SSH.
4. Unggah seluruh isi proyek ke folder `htdocs` melalui FTP, kecuali `.git`, `node_modules`, `tests`, isi `bootstrap/cache`, dan isi `storage/framework/cache`, `storage/framework/sessions`, serta `storage/framework/views`. Folder `storage/app/private`, `storage/framework/*`, dan `storage/logs` tetap harus ada.
5. Buat berkas `.env` produksi pada `htdocs` sesuai konfigurasi di atas.
6. Buat berkas `.htaccess` pada `htdocs` agar seluruh request diarahkan ke folder `public`. Aturan ini juga menutup akses langsung ke `.env` dan `storage`.

   ```
   RewriteEngine On
   RewriteRule (.*) /public/$1 [L]
   ```

   Berkas `public/.htaccess` bawaan Laravel tidak diubah.
7. Aktifkan SSL gratis pada panel hosting dan akses aplikasi melalui `https`.

### Optimasi cache

Pada server dengan akses SSH atau VPS, optimasi dijalankan dengan perintah berikut.

```
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pada InfinityFree perintah tersebut tidak dapat dijalankan karena tidak tersedia akses terminal, sehingga deployment didokumentasikan sebagai simulasi untuk bagian optimasi cache, sedangkan konfigurasi `APP_DEBUG=false` dan pengaturan `.env` produksi diterapkan langsung pada server.

### Pemeriksaan setelah deployment

- Login sebagai admin dan peserta berhasil dan diarahkan ke dashboard masing-masing.
- Dashboard menampilkan data event dari API.
- Unggah dan unduh bukti pembayaran berfungsi, dan berkas tidak dapat diakses langsung lewat URL.
- Akses ke `/.env` menghasilkan 404.
