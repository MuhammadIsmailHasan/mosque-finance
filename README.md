# Keuangan Kas Musholla

Sistem keuangan kas umum musholla. Laravel 12 · PHP 8.2 · MySQL · Tailwind CSS 4.

## Identitas lembaga

Nama, instansi induk, alamat, telepon, dan kredit footer dibaca dari `.env` (`ORG_NAME`, `ORG_PARENT`, `ORG_ADDRESS`, `ORG_PHONE`, `ORG_FAX`, `ORG_CITY`, `ORG_CREDIT`). Dipakai di header, kop PDF/Excel, judul halaman, dan footer. Kolom yang dikosongkan tidak ditampilkan. Logo ada di `public/images`. Di produksi, jalankan `php artisan config:clear` lalu `php artisan optimize` setelah mengubah nilai ini.

## Kebutuhan

- PHP 8.2+ dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`, `xml`, `intl` (opsional)
- Composer 2, Node.js 20+, MySQL 8 / MariaDB 10.6+

## Instalasi lokal (Docker Compose)

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

- Aplikasi: http://localhost:8000 (Vite dev server otomatis jalan di service `node`, port 5173)
- phpMyAdmin: http://localhost:8080 · MySQL dari host: `127.0.0.1:3307`
- Kredensial DB diambil dari `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`).
- Build aset produksi: `docker compose run --rm node npm run build` (hentikan dulu service `node`, lalu hapus `public/hot` jika ada).

### Demo ke perangkat lain di jaringan yang sama

Pilih salah satu:

- **Paling stabil (disarankan untuk demo):** `docker compose stop node`, `docker compose run --rm node npm run build`, lalu hapus file `public/hot`. Aset dimuat dari `public/build`, jadi bisa dibuka dari perangkat mana pun.
- **Tetap mode dev:** isi `VITE_DEV_HOST` di `.env` dengan IP PC (mis. `192.168.1.10`), lalu `docker compose restart node`. Buka `http://192.168.1.10:8000` dari perangkat lain. Kembalikan ke `localhost` setelah selesai.

Pastikan Windows Firewall mengizinkan port 8000 dan 5173.

## Instalasi lokal (XAMPP)

```bash
cd C:\xampp\htdocs\pa-masjid
composer install
php artisan key:generate
```

1. Buat database `pa_masjid` di phpMyAdmin (utf8mb4_unicode_ci).
2. Cek `.env` (DB, `ADMIN_EMAIL`, `ADMIN_DEFAULT_PASSWORD`).
3. Jalankan:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000 — admin di `/login` dengan email `ADMIN_EMAIL` dan password `ADMIN_DEFAULT_PASSWORD`. Sistem memaksa ganti password saat login pertama.

Seeder membuat: akun admin, saldo awal Rp 20.000.000 per 1 Desember 2026 (bisa diubah di **Pengaturan**), dan kategori bawaan.

## Deploy ke hosting OpenLiteSpeed

1. Upload proyek **tanpa** `node_modules`, jalankan `npm run build` di lokal lalu ikutkan `public/build`.
2. Paling aman: arahkan document root domain ke folder `public/`. Jika tidak bisa, `.htaccess` di root meneruskan semua request ke `public/` dan memblokir file sensitif.
3. Di WebAdmin OpenLiteSpeed: aktifkan **Rewrite** dan **Auto Load from .htaccess** untuk virtual host, lalu restart.
4. Pilih PHP 8.2 (lsphp82) dan aktifkan ekstensi di atas.
5. Salin `.env.example` → `.env`, isi `APP_URL` (https), kredensial DB, `ADMIN_EMAIL`, `ADMIN_DEFAULT_PASSWORD`; pastikan `APP_ENV=production`, `APP_DEBUG=false`.
6. Jalankan:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --seed --force
php artisan optimize
```

7. Folder `storage/` dan `bootstrap/cache/` harus bisa ditulis web server.
8. Setelah login pertama dan password diganti, kosongkan `ADMIN_DEFAULT_PASSWORD` di `.env`.

Setiap update kode: `php artisan optimize:clear && php artisan optimize`.

## Performa (target < 300 ms)

- Ringkasan bulanan di-cache dan otomatis diperbarui saat transaksi/pengaturan berubah.
- Halaman publik tanpa session/cookie sehingga bisa di-cache LSCache (`X-LiteSpeed-Cache-Control`); cache di-purge otomatis setiap admin menyimpan data.
- Chart.js dimuat terpisah hanya di halaman yang punya grafik.
- `php artisan optimize` wajib di produksi.

## Aturan data

- Nominal disimpan sebagai bilangan bulat rupiah (`BIGINT UNSIGNED`), dihitung di server.
- Saldo berjalan = saldo awal + pemasukan − pengeluaran, urut tanggal lalu ID.
- Periode yang dikunci tidak bisa ditambah/diubah/dihapus; koreksi dicatat di periode terbuka.
- Bukti transaksi disimpan di `storage/app/private/proofs` (tidak bisa diakses publik).
- Semua perubahan tercatat di tabel `audit_logs`.
