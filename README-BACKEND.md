# FirstTechnos Academy - Backend
Backend admin ditambahkan ke project Laravel yang diunggah.
Fitur: login/logout manual berbasis session dan Hash, middleware admin, dashboard, CRUD Artikel, Profil Perusahaan, Produk/Layanan, Galeri, upload gambar, validasi, serta export PDF DomPDF.

## Persiapan
- PHP 8.3+, Composer, Node.js/npm, MySQL/MariaDB atau SQLite.
- File `.env` sengaja tidak disertakan karena berisi rahasia konfigurasi lokal. Pertahankan `.env` milikmu.
- Jalankan `composer update barryvdh/laravel-dompdf --with-dependencies` untuk memasang DomPDF dan memperbarui composer.lock, lalu jalankan `composer install` pada pemasangan berikutnya.
- Atur koneksi database di `.env`.
- Jalankan `php artisan migrate`
- Jalankan `php artisan db:seed`
- Jalankan `php artisan storage:link`
- Jalankan `npm install` lalu `npm run build`
- Jalankan `php artisan serve`

## Login awal
URL: `/admin/login`
Email: `admin@firsttechnos.test`
Password: `AdminFTA!2026`
Ganti password demo sebelum aplikasi dipublikasikan.

Migration users/products yang sudah ada tetap dipakai. Ditambahkan tabel articles, company_profiles, galleries. Jangan menjalankan `migrate:fresh` pada database yang berisi data.
Laporan PDF produk tersedia pada menu Laporan PDF. Upload disimpan pada `storage/app/public`.
