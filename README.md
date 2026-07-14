#  InvenTrack Pro

**InvenTrack Pro** adalah aplikasi Sistem Manajemen Inventaris berbasis web yang dibangun menggunakan arsitektur **PHP MVC (Model-View-Controller)** murni. Aplikasi ini dirancang untuk memudahkan proses pendataan barang, manajemen stok, hingga pengajuan peminjaman dan pengambilan barang secara *real-time*.

##  Fitur Utama

- ** Multi-role Authentication:** Sistem login aman dengan pemisahan hak akses antara Administrator dan User/Staff.
- ** Interactive Dashboard:** Ringkasan statistik inventaris dengan grafik visual menggunakan Chart.js.
- ** Manajemen Inventaris & Kategori:** CRUD data barang, pengaturan batas minimum stok (alert), dan upload gambar barang.
- ** Manajemen Transaksi (Request):** Sistem pengajuan peminjaman atau pengambilan barang oleh user.
- ** Real-time Notifikasi:** Lonceng notifikasi berbasis database untuk admin (saat ada request baru) dan user (saat request di-approve/reject).
- ** User Management:** Admin dapat menambah, mengubah, dan menghapus akses pengguna lain.
- ** Laporan (Report):** Fitur filter dan rekap riwayat transaksi yang siap dicetak.

##  Teknologi yang Digunakan

- **Backend:** PHP 8+ (Native MVC)
- **Database:** MySQL (PDO Extension)
- **Frontend/Styling:** Tailwind CSS (via CDN)
- **Icons & Fonts:** FontAwesome 6, Plus Jakarta Sans, Sora
- **Charts:** Chart.js

##  Panduan Instalasi (Localhost)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di komputer Kamu:

1. **Clone Repository**
   ```bash
   git clone [https://github.com/username-kamu/inventrack.git](https://github.com/username-kamu/inventrack.git)
   cd inventrack