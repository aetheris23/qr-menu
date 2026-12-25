# 🍜 MenuQR — QR Menu Digital untuk UMKM

Aplikasi **menu digital berbasis QR Code** untuk warung, kafe, dan restoran, dibangun dengan **PHP Native (tanpa framework)** berarsitektur ala Laravel: MVC, front controller, routing, `.env`, dan autoloader PSR-4.

Pemilik usaha membuat menu digital (foto, harga, kategori), mencetak QR Code, dan pelanggan cukup memindai QR untuk melihat menu. Dilengkapi **modul Kasir (POS)** multi-karyawan dengan transaksi yang terisolasi per toko.

## ✨ Fitur

**Pemilik Usaha**
- Multi-tenant: setiap toko punya slug, menu, kategori, QR, dan transaksi terpisah
- CRUD menu + foto produk + badge rekomendasi + status tersedia/habis
- CRUD kategori dengan urutan tampil
- QR Code generator (unduh PNG berbagai ukuran + mode cetak)
- Halaman menu publik mobile-first dengan pencarian & filter kategori
- Paket langganan Rp15.000 / Rp30.000 / Rp50.000 per bulan + trial 7 hari
- Manajemen akun kasir (buat, nonaktifkan, hapus, reset password)
- Dashboard statistik interaktif (chart, count-up, progress masa aktif)

**Kasir**
- Point of Sale (POS): grid menu, keranjang, metode tunai/QRIS/debit, hitung kembalian
- Struk thermal siap cetak
- Riwayat transaksi + omzet harian (terisolasi per toko)

**Keamanan**
- Password hashing (`password_hash`), CSRF token, session hardening
- Isolasi data berlapis: scope `user_id` + guard `Tenant::assertOwns()`
- Security Sentinel: deteksi pola SQLi/XSS/traversal & brute-force login
- **Kill Switch**: memutus aplikasi dari database otomatis saat serangan, atau manual via dashboard / URL panik bersetting `KILL_SECRET`
- Log audit di `storage/security.log`

## 🧱 Tech Stack

- PHP ≥ 7.4 (disarankan 8.x) — native, tanpa Composer
- MySQL / MariaDB
- Bootstrap 5 + Bootstrap Icons + Chart.js (CDN)
- Apache + mod_rewrite

## 📁 Struktur Project

    qr-menu/
    ├── .env.example            # template konfigurasi (salin jadi .env)
    ├── .htaccess               # rewrite ke public/
    ├── core/                   # mini-framework: Router, View, DB, Auth, Csrf, KillSwitch, Security
    ├── app/
    │   ├── Controllers/        # Auth, Dashboard, Menu, Kategori, Qr, Langganan, Pengaturan, Kasir, Karyawan, Public, Security
    │   └── Models/             # User, Menu, Kategori, Paket, Langganan, Karyawan, Transaksi, TransaksiDetail
    ├── routes/web.php          # seluruh rute GET/POST + middleware auth/role
    ├── resources/views/        # seluruh tampilan + layouts/app.php
    ├── public/                 # document root
    │   ├── index.php           # satu-satunya entry point
    │   ├── assets/css/style.css
    │   └── uploads/            # foto menu & logo (runtime)
    ├── storage/                # lock file, log keamanan, strike counter (runtime)
    └── database.sql            # skema + seed paket langganan

## 🚀 Instalasi

1. **Clone & siapkan folder**
   - Letakkan project di document root, mis. `htdocs/qr-menu` (XAMPP).
2. **Konfigurasi**
   - Salin `.env.example` → `.env`, lalu sesuaikan kredensial DB dan `KILL_SECRET`.
3. **Database**
   - Import `database.sql` lewat phpMyAdmin/CLI.
4. **Apache**
   - Pastikan `mod_rewrite` aktif dan `AllowOverride All` untuk folder project.
5. **Akses**
   - Buka `http://localhost/qr-menu/` → daftar sebagai pemilik → selesai.
   - Buat akun kasir via menu **Akun Kasir**, lalu login memakai username kasir.

> Akses satu jaringan (LAN): pastikan firewall mengizinkan port 80, lalu buka `http://IP-LAPTOP/qr-menu/` dari perangkat lain. `APP_URL=auto` membuat link & QR menyesuaikan host secara otomatis.

## 🔐 Catatan Keamanan Repo

- **JANGAN** meng-commit `.env`, isi `storage/`, dan isi `public/uploads/` — semuanya sudah masuk `.gitignore`.
- Ganti `KILL_SECRET` di setiap environment deployment.
- Hapus file diagnostik sementara (mis. `public/cek-kasir.php`) sebelum deploy.

## 🗺️ Route Utama

    GET  /                     Landing page
    GET  /login, /register     Autentikasi (pemilik & kasir)
    GET  /dashboard            Dashboard pemilik
    GET/POST /menu, /kategori  Manajemen menu & kategori (pemilik)
    GET  /qr, /qr_download     Generator & unduh QR (pemilik)
    GET/POST /langganan        Paket & simulasi pembayaran (pemilik)
    GET/POST /pengaturan       Profil toko + zona darurat kill switch (pemilik)
    GET/POST /karyawan         Manajemen akun kasir (pemilik)
    GET  /kasir                POS (pemilik & kasir)
    POST /kasir/simpan         Simpan transaksi
    GET  /kasir/struk          Struk cetak
    GET  /kasir/riwayat        Riwayat & omzet
    GET  /m?slug=...           Menu publik (hasil scan QR)
    GET  /panic?token=...      Kill switch jarak jauh pemilik

## 🛣️ Roadmap

- [ ] Payment gateway (Midtrans/Xendit) menggantikan simulasi transfer
- [ ] Laporan penjualan harian/bulanan + export CSV
- [ ] Manajemen stok sederhana
- [ ] Tema menu publik per toko
- [ ] QR offline via bundle phpqrcode

## 📄 Lisensi

MIT — bebas dipakai & dimodifikasi untuk keperluan komersial UMKM.

Dibuat dengan ❤️ untuk pelaku usaha Indonesia.