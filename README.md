## Deploy Alineas Studio Booking ke Vercel

1. Impor repositori GitHub ini ke Vercel. Pilih root repositori dan branch produksi `main`. Vercel mendeteksi `Dockerfile.vercel` sebagai Container Runtime. Image berisi PHP 8.4, Apache, dependensi Composer produksi, serta hasil build Vite. [Dokumentasi Vercel](https://vercel.com/docs/functions/runtimes/container)
2. Isi Environment Variables untuk lingkungan yang akan dipakai. Gunakan database dan kunci aplikasi tersendiri untuk Preview dan Production.

   | Variabel | Nilai |
   | --- | --- |
   | `APP_KEY` | Kunci stabil per lingkungan. Buat sekali dengan `php artisan key:generate --show` dan simpan nilainya di Vercel. |
   | `APP_URL` | URL HTTPS aplikasi booking di lingkungan tersebut. |
   | `DB_CONNECTION` | `pgsql` (default image) atau `mysql`. |
   | `DB_URL` | URL koneksi database persisten dari penyedia, beserta opsi TLS yang diberikan. Database menyimpan booking, sesi, dan cache. |
   | `STUDIO_WHATSAPP_NUMBER` | Nomor admin dengan kode negara, misalnya `6285213385280`. |
   | `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET` | Untuk unggahan foto dari panel admin. Atur `AWS_ENDPOINT` dan `AWS_URL` jika menggunakan penyimpanan kompatibel S3 dengan endpoint khusus. |

3. Jalankan migrasi dari mesin rilis yang terhubung ke database tujuan. Dengan PHP 8.4 dan Composer, instal dependensi melalui `composer install --no-dev`, lalu jalankan `php artisan migrate --force` dengan environment tujuan. Migrasi cukup dijalankan sekali per rilis yang mengubah skema. Isi paket aktif beserta harga resmi melalui panel admin.
4. Jalankan Deploy di Vercel. Periksa `/up` untuk kesehatan aplikasi, `/booking` untuk katalog dan koneksi database, lalu buka satu paket untuk memastikan kalender dan aset Vite dimuat. Gunakan URL HTTPS yang berakhir dengan `/booking` untuk menu portofolio dan tautan WhatsApp.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
