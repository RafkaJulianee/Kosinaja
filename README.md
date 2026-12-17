<div align="center">

# Kosin Aja

**Platform SaaS Manajemen Kos & Pencarian Hunian Terpadu**

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Google OAuth](https://img.shields.io/badge/Google-OAuth%202.0-4285F4?style=for-the-badge&logo=google&logoColor=white)

</div>

---

## Tentang Kosin Aja

**Kosin Aja** adalah aplikasi web manajemen properti kos multi-tenant yang menghubungkan **Pemilik/Admin Kos**, **Penghuni**, dan **Super Admin** dalam satu platform. Mulai dari pencarian kamar, pengajuan sewa, kontrak digital, penagihan bulanan, pengaduan fasilitas, hingga langganan SaaS berbasis QRIS.

---

## Alur Kerja Sistem

```mermaid
flowchart TD
    A[Pengunjung / Landing Page] -->|Cari Kos & Pilih Kamar| B[Form Booking Kamar / Daftar Google]
    B -->|Status Akun: Pending| C[Admin Kos Setujui Booking]
    C -->|Akun Penghuni Aktif + Kontrak Dibuat| D[Portal Penghuni]
    D -->|Bayar Tagihan & Upload Bukti| E[Verifikasi Pembayaran Admin Kos]

    A -->|Daftar Mitra Admin Kos| F[Form Daftar / Google OAuth]
    F -->|Langsung Aktif: Uji Coba 1 Bulan| G[Portal Admin Kos]
    G -->|Pilih Paket & Upload Bukti QRIS| H[Verifikasi Pembayaran Super Admin]
    H -->|Paket Aktif| G
    G -->|Lewat 1 Bulan Belum Langganan| I[Dinonaktifkan Otomatis / Manual]
```

### 1. Alur Calon Penghuni & Penghuni
1. Pengunjung mencari kos di halaman utama (`/`), melihat detail kos, lokasi Google Maps, tempat terdekat, dan daftar kamar.
2. Pada halaman **Ajukan Penyewaan Kamar**, calon penghuni mengisi data diri (atau klik **Daftar dengan Google** untuk isi otomatis).
3. Setelah dikirim, akun penghuni dibuat dengan status **Pending** dan pengajuan masuk ke **Admin Kos**.
4. Saat **Admin Kos** menyetujui booking:
   - Akun penghuni otomatis **Aktif** dan dapat login ke **Portal Penghuni**.
   - Kontrak sewa otomatis dibuat dan status kamar berubah menjadi **Terisi**.
5. Di Portal Penghuni, penghuni dapat memantau kontrak, membayar tagihan bulanan, melihat riwayat pembayaran, serta mengirim pengaduan.

### 2. Alur Pemilik / Admin Kos (Uji Coba 1 Bulan)
1. Pemilik kos mendaftar melalui halaman `/register` (manual atau **Daftar dengan Google**).
2. Akun **langsung aktif** dengan **Uji Coba Gratis 1 Bulan** tanpa perlu menunggu konfirmasi Super Admin.
3. Admin Kos dapat langsung melengkapi profil kos, foto, titik lokasi Google Maps, fasilitas, peraturan, serta menambah data kamar.
4. Sebelum atau sesudah masa uji coba 1 bulan berakhir, Admin Kos dapat memilih paket berlangganan dan mengunggah bukti transfer QRIS.
5. Jika lewat 1 bulan belum berlangganan, akun dapat dinonaktifkan oleh Super Admin atau otomatis oleh sistem (`kosin:expire-trials`).

### 3. Alur Super Admin
1. Mengelola seluruh mitra **Admin Kos** (memantau status aktif, sisa hari uji coba, mengaktifkan/menonaktifkan akun).
2. Mengatur **Paket Langganan** (harga, batas maksimal kamar, durasi, dan fitur).
3. Memverifikasi bukti pembayaran langganan QRIS dari Admin Kos.
4. Memantau **Transaksi Langganan**, **Laporan Pendapatan**, **Notifikasi**, serta mengatur identitas platform dan gambar **QRIS DANA Resmi**.

---

## Ringkasan Fitur per Peran

| Peran | Fitur Utama |
| :--- | :--- |
| **Publik** | Katalog kos, detail kos & kamar, deteksi tempat terdekat & jarak (km), form booking kamar |
| **Penghuni** | Beranda, info kamar, kontrak sewa, tagihan & upload bukti bayar, riwayat pembayaran, pengaduan, notifikasi, profil |
| **Admin Kos** | Dashboard, profil & fasilitas kos (Google Maps), CRUD kamar & multi-foto, konfirmasi booking, kontrak sewa, tagihan & verifikasi bayar, pengaduan, notifikasi, paket & langganan |
| **Super Admin** | Dashboard SaaS, kelola data Admin Kos, CRUD paket langganan, verifikasi pembayaran QRIS, transaksi langganan, laporan pendapatan, notifikasi, pengaturan platform |

---

## Cara Menjalankan di Lokal

1. **Clone & masuk ke folder proyek**
   ```powershell
   git clone https://github.com/RafkaJulianee/Kosinaja.git
   cd Kosinaja
   ```
2. **Install dependency**
   ```powershell
   composer install
   ```
3. **Siapkan `.env` & App Key**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database MySQL (`DB_DATABASE=kosinaja`) dan kredensial Google OAuth (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback`).
4. **Migrasi database & storage link**
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```
5. **Jalankan server lokal**
   ```powershell
   php artisan serve
   ```
   Buka di browser: **`http://localhost:8000`**
