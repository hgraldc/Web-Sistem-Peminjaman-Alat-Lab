# Laporan Praktikum: Sistem Peminjaman Lab

## 1. Pendahuluan

Sistem Peminjaman Lab ini dikembangkan untuk mengotomatisasi dan menyederhanakan proses peminjaman alat-alat laboratorium. Sebelumnya, proses peminjaman seringkali dilakukan secara manual, yang rentan terhadap kesalahan pencatatan, kesulitan dalam pelacakan inventaris, dan kurangnya efisiensi. Aplikasi ini bertujuan untuk mengatasi masalah tersebut dengan menyediakan platform terpusat untuk manajemen peminjaman alat.

## 2. Tujuan

Tujuan utama dari pengembangan sistem ini adalah:
*   Memfasilitasi proses pengajuan dan persetujuan peminjaman alat laboratorium secara digital.
*   Mengelola inventaris alat laboratorium secara efisien, termasuk informasi stok dan ketersediaan.
*   Menyediakan antarmuka yang berbeda untuk pengguna (mahasiswa) dan administrator, sesuai dengan peran dan hak akses masing-masing.
*   Mencatat riwayat peminjaman untuk tujuan audit dan pelaporan.

## 3. Metodologi

Sistem ini dibangun menggunakan kerangka kerja (framework) **Laravel** (PHP) untuk bagian *backend* dan **Inertia.js** dengan **Vue.js** untuk *frontend*, menciptakan pengalaman aplikasi satu halaman (SPA) yang responsif. Basis data menggunakan **MySQL** (atau SQLite untuk pengembangan lokal). Desain antarmuka pengguna (UI) diimplementasikan dengan **Tailwind CSS** untuk memastikan tampilan yang modern dan *mobile-friendly*.

Arsitektur yang digunakan adalah Model-View-Controller (MVC) yang merupakan pola desain standar Laravel, dengan Inertia.js menjembatani komunikasi antara backend Laravel dan frontend Vue.js.

## 4. Hasil dan Pembahasan

Sistem Peminjaman Lab berhasil diimplementasikan dengan fitur-fitur utama sebagai berikut:

*   **Autentikasi Pengguna:** Mendukung peran `admin` dan `mahasiswa` dengan sistem login yang aman.
*   **Manajemen Alat:** Administrator dapat menambah, mengedit, dan menghapus data alat laboratorium, termasuk informasi stok.
*   **Pengajuan Peminjaman:** Mahasiswa dapat melihat daftar alat yang tersedia dan mengajukan permohonan peminjaman dengan detail seperti tanggal pinjam/kembali, jumlah, keperluan, dan lampiran dokumen.
*   **Verifikasi Peminjaman:** Administrator memiliki kemampuan untuk menyetujui atau menolak permohonan peminjaman. Proses ini juga secara otomatis memperbarui stok alat.
*   **Riwayat Peminjaman:** Setiap pengguna dapat melihat riwayat peminjaman mereka, sementara administrator dapat melihat seluruh riwayat peminjaman.
*   **Validasi Stok:** Sistem melakukan validasi stok saat pengajuan peminjaman dan persetujuan oleh admin untuk mencegah peminjaman melebihi stok yang tersedia.

Selama pengembangan, beberapa perbaikan dilakukan, termasuk penyesuaian nama kolom `user_id` menjadi `mahasiswa_id` untuk konsistensi dengan skema basis data dan logika aplikasi, serta memastikan data peminjaman yang baru diajukan muncul dengan benar di riwayat dan manajemen admin.

## 5. Kesimpulan

Sistem Peminjaman Lab ini berhasil memenuhi tujuan untuk mengotomatisasi proses peminjaman alat laboratorium, meningkatkan efisiensi, dan meminimalkan kesalahan. Dengan adanya peran pengguna yang jelas dan manajemen inventaris yang terpusat, sistem ini diharapkan dapat memberikan kontribusi signifikan dalam pengelolaan fasilitas laboratorium. Pengembangan lebih lanjut dapat mencakup fitur notifikasi, integrasi dengan sistem kalender, atau pelaporan yang lebih canggih.
