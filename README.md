# Sistem Peminjaman Lab

Ini adalah aplikasi berbasis Laravel untuk mengelola peminjaman peralatan laboratorium.

## Setup dan Instalasi

Untuk menjalankan proyek ini di mesin lokal Anda, ikuti langkah-langkah berikut:

1.  **Kloning repositori (jika belum):**
    ```bash
    git clone <repository_url>
    cd sistem-peminjaman-lab
    ```

2.  **Instal Dependensi PHP:**
    ```bash
    composer install
    ```

3.  **Instal Dependensi Node.js:**
    ```bash
    npm install
    ```

4.  **Salin File Lingkungan (.env):**
    ```bash
    cp .env.example .env
    ```

5.  **Buat Kunci Aplikasi:**
    ```bash
    php artisan key:generate
    ```

6.  **Konfigurasi Database:**
    Buka file `.env` dan konfigurasikan koneksi database Anda. Contoh, jika menggunakan MySQL:
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=sistem_peminjaman_lab
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    Jika Anda menggunakan `database.sqlite`, pastikan `DB_CONNECTION` diatur ke `sqlite` dan file `database.sqlite` ada di direktori `database`.

7.  **Jalankan Migrasi Database:**
    Ini akan membuat tabel yang diperlukan di database Anda.
    ```bash
    php artisan migrate
    ```

8.  **Seed Database (Opsional, untuk data dummy dan pengguna awal):**
    Ini akan mengisi database Anda dengan beberapa data awal, termasuk pengguna admin dan mahasiswa.
    ```bash
    php artisan db:seed
    ```

9.  **Mulai Server Pengembangan:**
    ```bash
    php artisan serve
    ```

10. **Kompilasi Aset Frontend:**
    Di terminal terpisah, jalankan perintah berikut untuk mengkompilasi aset CSS dan JavaScript Anda:
    ```bash
    npm run dev
    ```

    Aplikasi Anda sekarang seharusnya dapat diakses di `http://127.0.0.1:8000` (atau alamat yang ditampilkan di terminal Anda setelah `php artisan serve`).

## Kredensial Login

Anda dapat menggunakan kredensial berikut untuk masuk:

### Akun Admin
-   **Email:** `admin@example.com`
-   **Kata Sandi:** `Admin123`

### Akun Mahasiswa
-   **Email:** `hafizh.geraldy7@gmail.com`
-   **Kata Sandi:** `qwerty123`

**Catatan tentang Peran Pengguna:**
-   **Akun Mahasiswa:** Gunakan akun ini untuk melihat peralatan yang tersedia dan mengajukan permohonan peminjaman.
-   **Akun Admin:** Gunakan akun ini untuk mengelola peralatan (menambah, mengedit, menghapus, termasuk mengunggah gambar), menyetujui/menolak permohonan peminjaman, dan melihat semua riwayat peminjaman.
