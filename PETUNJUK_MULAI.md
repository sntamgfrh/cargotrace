# Petunjuk Menjalankan CargoTrace

## 1. Persiapan

Pastikan perangkat memiliki PHP 8.3+ beserta ekstensi `pdo_mysql`, `pdo_sqlite` (for tests), `curl`, `mbstring`, `dom`, `xml`, `xmlwriter`, `simplexml`, `xmlreader`, `ctype`, `fileinfo`, `tokenizer`, dan `openssl`; Composer 2; serta MySQL 8+ atau MariaDB yang kompatibel. Folder `vendor` tersedia di arsip untuk memudahkan setup lokal.

## 2. Ekstrak dan siapkan database

1. Ekstrak folder `CargoTrace` ke folder web server lokal, misalnya `C:\laragon\www\CargoTrace`.
2. Jalankan MySQL dari Laragon/XAMPP.
3. Buat database `cargotrace` melalui phpMyAdmin atau perintah SQL `CREATE DATABASE cargotrace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`.
4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
6. Isi `CARGOTRACE_DEMO_PASSWORD` dengan password unik minimal 12 karakter. Seeder tidak lagi menggunakan password demo bawaan.

Contoh konfigurasi (gunakan nilai milikmu sendiri):

```dotenv
APP_ENV=local
APP_URL=http://127.0.0.1:8000
APP_DEBUG=false
DB_DATABASE=cargotrace
DB_USERNAME=root
DB_PASSWORD=
CARGOTRACE_DEMO_PASSWORD=buat-password-demo-unik-minimal-12-karakter
```

## 3. Siapkan dan jalankan aplikasi

Buka terminal pada folder proyek:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan optimize:clear
php artisan serve
```

Buka `http://127.0.0.1:8000`. Jangan jalankan `migrate:fresh` pada database yang berisi data penting. Buat backup database sebelum menerapkan perubahan skema.

## 4. Akun demo lokal

| Peran | Email | Halaman login |
|---|---|---|
| Administrator | `admin@cargotrace.test` | `/administrator/login` |
| Operator Logistik | `operator@cargotrace.test` | `/operator/login` |
| Customer | `customer@cargotrace.test` | `/customer/login` |

Ketiga akun menggunakan nilai rahasia yang kamu set sendiri pada `CARGOTRACE_DEMO_PASSWORD`. Jangan menulis password tersebut di README publik atau membagikannya. Ganti lagi sebelum demo online.

## 5. Menjalankan dengan Docker

1. Salin `.env.example` menjadi `.env`.
2. Isi `APP_URL`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `CARGOTRACE_DEMO_PASSWORD`, dan pastikan `APP_DEBUG=false`. Buat `APP_KEY` unik sebelum start, misalnya di Linux: `printf 'APP_KEY=base64:%s\n' "$(openssl rand -base64 32 | tr -d '\n')"`, lalu salin hasilnya ke `.env`. Jangan commit file `.env`.
3. Jalankan:

```bash
docker compose up -d --build
```

4. Untuk membuat data demonstrasi (hanya bila diperlukan):

```bash
docker compose exec app php artisan db:seed --force
```

Aplikasi tersedia pada port yang dikonfigurasi di `APP_PORT` (default `8080`). Sebelum dibuka ke internet, siapkan domain, HTTPS/reverse proxy, firewall, backup, monitoring, dan kredensial rahasia di server.

## 6. Pengujian

```bash
php artisan test
php artisan route:list
php artisan migrate:status
```

Jalankan test pada database test terpisah, bukan database produksi. Ekstensi PHP `dom`, `mbstring`, dan `xmlwriter` wajib tersedia untuk PHPUnit.

## 7. Catatan fitur

- Peta admin/operator memakai Leaflet dengan layer jalan, satelit, medan, transportasi, dan radar cuaca.
- Marker dan garis rute berasal dari koordinat lokasi/event tracking di database, bukan GPS fisik real-time.
- Cuaca Open-Meteo bersifat kontekstual, bukan bukti atau prediksi keterlambatan.
- Berita logistik diambil dari GDELT; layanan eksternal dapat berubah atau tidak tersedia.
- Timeline menggabungkan tracking dan exception secara kronologis serta membedakan jenis event.

## 8. Troubleshooting

- `could not find driver`: aktifkan `pdo_mysql` pada `php.ini`, lalu restart PHP.
- `Class DOMDocument not found`: aktifkan `dom`, `xml`, `xmlwriter`, `simplexml`, dan `xmlreader`.
- `Database connection refused`: pastikan MySQL aktif dan konfigurasi host, port, nama database, username, dan password benar.
- Peta/berita/cuaca kosong: periksa koneksi internet dan ketersediaan layanan eksternal.
