## Mode sementara tanpa database

Aplikasi publik menampilkan enam pilihan paket foto dan photobooth dari `config/booking_catalog.php`. Formulir meminta nama, WhatsApp, jumlah orang, serta waktu yang diinginkan. Setelah diisi, aplikasi menyiapkan pesan untuk WhatsApp admin. Admin mengonfirmasi ketersediaan dan harga melalui percakapan. Formulir tidak menyimpan data dan tidak membuat reservasi otomatis.

Untuk Vercel, atur `APP_KEY` dan `STUDIO_WHATSAPP_NUMBER`. `APP_URL` perlu diisi sesuai domain HTTPS apabila menggunakan domain khusus. Konfigurasi container memakai sesi berbasis cookie dan cache dalam memori, sehingga `DB_URL` tidak diperlukan untuk halaman publik ini. Setelah push, jalankan redeploy agar image terbaru digunakan.

Ubah pilihan paket dan deskripsinya di `config/booking_catalog.php` jika paket studio berubah. Foto paket berada di `public/images/portfolio`.
