# HALOPAW – Healthy Pets, Happy Paws

Platform layanan kesehatan, perawatan, penitipan, dan toko kebutuhan hewan peliharaan berbasis Laravel, Bootstrap 5, dan SQLite.

## Cara Menjalankan Secara Lokal

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` di browser.

## Akun Demo (Password semua akun: `password`)

- **Pelanggan:** `user@gmail.com` (user)
- **Dokter Hewan:** `drh.aero@halopaw.com` (drh. Aero)
- **Admin Klinik:** `admin@halopaw.com` (Anggraini Mutiara Sundoro)
- **Owner / Superadmin:** `owner@halopaw.com` (Aero Dhimas Syarif)

Masuk melalui halaman `/masuk` menggunakan salah satu dari 4 akun di atas.
