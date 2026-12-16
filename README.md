# CarRental

**Aplikasi manajemen rental mobil** berbasis Laravel 10 untuk admin: kelola armada, penyewa,
transaksi penyewaan, pelanggan, hingga pembayaran online.

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](composer.json)
[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![MySQL](https://img.shields.io/badge/MySQL-supported-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com)
[![Midtrans](https://img.shields.io/badge/payment-Midtrans-0A2540)](https://midtrans.com)
[![License](https://img.shields.io/badge/license-MIT-blue)](LICENSE)

## Tentang

CarRental adalah aplikasi backend admin untuk usaha rental mobil. Admin dapat mencatat merk dan
unit mobil beserta fotonya, mendata penyewa, membuat transaksi penyewaan, mengelola pelanggan,
serta mencetak laporan. Pembayaran dapat diproses lewat **Midtrans Snap**, dan login tersedia
dengan akun biasa maupun **Google OAuth**.

## Fitur

| Modul | Kemampuan |
| --- | --- |
| **Merk** | CRUD merk kendaraan |
| **Mobil** | CRUD unit mobil + unggah foto |
| **Penyewa** | CRUD data penyewa + foto identitas |
| **Penyewaan** | Transaksi sewa, status, dan pembayaran Midtrans Snap |
| **Customer** | Data pelanggan |
| **User** | Manajemen akun admin |
| **Laporan** | Form & cetak laporan user, merk, mobil, penyewa, penyewaan |
| **Autentikasi** | Login admin + Google OAuth (Laravel Socialite) |

## Teknologi

- PHP 8.1+ · Laravel 10
- MySQL/MariaDB
- Blade · Tailwind CSS · Vite
- Midtrans PHP SDK · Laravel Socialite

## Instalasi

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
```

Atur database dan layanan di `.env`, lalu:

```bash
php artisan migrate
php artisan storage:link     # untuk foto mobil & penyewa
npm run build

php artisan serve
```

Buka <http://127.0.0.1:8000>, login lewat `/backend/login`.

### Variabel lingkungan penting

| Variabel | Fungsi |
| --- | --- |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Koneksi database |
| `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_MERCHANT_ID` | Pembayaran Midtrans |
| `MIDTRANS_IS_PRODUCTION`, `MIDTRANS_IS_SANITIZED`, `MIDTRANS_IS_3DS` | Mode Midtrans |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URL` | Login Google |

Semua kunci di atas dikelola lewat `.env` (tidak pernah ditulis di kode).

## Struktur Proyek

```
app/
├── Http/Controllers/
│   ├── BerandaController.php
│   ├── CustomerController.php
│   ├── LoginController.php
│   ├── MerkController.php
│   ├── MobilController.php
│   ├── PenyewaController.php
│   ├── PenyewaanController.php
│   └── UserController.php
└── Models/
    ├── Customer.php   ├── FotoMobil.php   ├── FotoPenyewa.php
    ├── Merk.php       ├── Mobil.php       ├── Penyewa.php
    ├── Penyewaan.php  └── User.php
database/migrations/     # skema lengkap (merk, mobil, penyewa, penyewaan, ...)
resources/views/         # backend, v_mobil, v_penyewaan, v_customer, v_layouts
routes/web.php
```

## Pengujian

```bash
php artisan test
# atau
vendor/bin/phpunit
```

## Kontribusi

Lihat [CONTRIBUTING.md](CONTRIBUTING.md). Untuk masalah keamanan, ikuti [SECURITY.md](SECURITY.md).

## Lisensi

[MIT](LICENSE) © 2026 Muhammad Arfan Jordan Nalole
