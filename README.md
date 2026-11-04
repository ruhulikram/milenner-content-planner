# Milenner Content Planner

⚠️ **Status Proyek: Unfinished (Belum Selesai / Sedang Dalam Pengembangan)** ⚠️

Aplikasi web **Milenner Content Planner** ditujukan sebagai alat bantu manajemen dan perencanaan konten terpusat. Proyek ini dibangun dengan Framework Laravel dan saat ini masih dalam tahap pengerjaan (Work in Progress). Meskipun belum sempurna, struktur utamanya sudah aman untuk digunakan dan dilanjutkan pengembangannya oleh orang lain.

## Persyaratan
- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL / MariaDB

## Panduan Instalasi Lokal

Ikuti langkah-langkah berikut untuk menjalankan proyek ini di komputer Anda:

1. **Clone repository**
   ```bash
   git clone https://github.com/ruhulikram/milenner-content-planner.git
   cd milenner-content-planner
   ```

2. **Install Dependensi PHP & Frontend**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Persiapkan File Environment**
   Salin file konfigurasi bawaan.
   ```bash
   cp .env.example .env
   ```
   *(Untuk pengguna sistem operasi Windows, gunakan perintah `copy .env.example .env`)*

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   Beri nama database di DBMS Anda, lalu sesuaikan koneksi database pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=milenner_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Jalankan Migrasi & Seeder Database**
   Pastikan Anda menjalankan seeder untuk memasukkan Role dan User default ke dalam aplikasi.
   ```bash
   php artisan migrate:fresh --seed
   ```

   **Akun Default (Seeder):**
   | Role | Email | Password |
   | :--- | :--- | :--- |
   | **Admin** | `admin@milenner.com` | `password` |
   | **User** | `user@milenner.com` | `password` |

7. **Jalankan Aplikasi**
   Jalankan development server:
   ```bash
   php artisan serve
   ```
   Aplikasi akan tersedia di `http://localhost:8000`.

## Catatan
Karena proyek ini masih **unfinished**, Anda mungkin akan menemukan beberapa fitur UI yang belum lengkap, route kosong, atau tombol yang belum responsif. Silakan kustomisasi atau lanjutkan pengerjaannya sesuai kebutuhan Anda.

## Lisensi
Proyek ini bersifat open-source di bawah [MIT License](LICENSE).
