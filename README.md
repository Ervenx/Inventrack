# InvenTrack Pro

<img width="1896" height="897" alt="Screenshot (719)" src="https://github.com/user-attachments/assets/0bf04d89-e0b1-4df4-b73b-e4e50c20da89" />

<img width="959" height="446" alt="image" src="https://github.com/user-attachments/assets/be784182-600a-4b8a-9738-29b00efc91f7" />

<img width="958" height="448" alt="image" src="https://github.com/user-attachments/assets/a9c42fb0-f692-44b4-9143-3e76fc80d6da" />

**InvenTrack Pro** adalah aplikasi Sistem Manajemen Inventaris berbasis web yang dibangun menggunakan arsitektur **PHP MVC (Model-View-Controller)** murni. Aplikasi ini dirancang untuk memudahkan proses pendataan barang, manajemen stok, hingga pengajuan peminjaman dan pengambilan barang secara *real-time*.

## Fitur Utama

- **Multi-role Authentication:** Sistem login aman dengan pemisahan hak akses antara Administrator dan User/Staff.
- **Interactive Dashboard:** Ringkasan statistik inventaris dengan grafik visual menggunakan Chart.js.
- **Manajemen Inventaris & Kategori:** CRUD data barang, restock, pengaturan batas minimum stok (alert), dan upload gambar barang.
- **Manajemen Transaksi (Request):** Sistem pengajuan peminjaman atau pengambilan barang oleh user.
- **Notifikasi:** Lonceng notifikasi berbasis database untuk admin (saat ada request baru) dan user (saat request di-approve/reject).
- **User Management:** Admin dapat menambah, mengubah, dan menghapus akses pengguna lain.
- **Laporan (Report):** Fitur filter dan rekap riwayat transaksi yang siap dicetak.

## Teknologi yang Digunakan

- **Backend:** PHP 8+ (Native MVC)
- **Database:** MySQL / MariaDB (PDO)
- **Frontend/Styling:** Tailwind CSS (via CDN)
- **Icons & Fonts:** FontAwesome 6, Plus Jakarta Sans, Sora
- **Charts:** Chart.js

## Struktur Folder

```
api/index.php       Pintu masuk di Vercel (meneruskan ke public/index.php)
app/Controllers     Alur tiap halaman
app/Models          Query database
app/Views           Tampilan. Bagian yang dipakai bersama ada di app/Views/layouts
config/config.php   Pengaturan URL dan database (dari .env / environment variable)
core                Router, Controller, Model, Session, dan fungsi bantu
public              index.php dan aset (gambar, foto upload)
inventrack.sql      Struktur tabel dan data contoh
```

## Menjalankan di Komputer (Laragon / XAMPP)

1. Clone ke folder web server (`C:\laragon\www` atau `C:\xampp\htdocs`):

   ```bash
   git clone https://github.com/Ervenx/Inventrack.git inventrack
   ```

2. Buat database bernama `inventrack` di phpMyAdmin, lalu import `inventrack.sql`.
3. Buka `http://localhost/inventrack`.

Kalau nama folder atau user/password MySQL kamu berbeda, salin `.env.example` menjadi `.env` lalu sesuaikan isinya.

## Deploy ke Vercel

Vercel tidak menyediakan MySQL dan tidak punya disk permanen. Karena itu database memakai layanan cloud, sedangkan session login dan foto yang di-upload disimpan di database tersebut.

1. Siapkan database MySQL cloud, misalnya [TiDB Cloud](https://tidbcloud.com), lalu import `inventrack.sql`.
2. Di Vercel, import repository ini dan isi Environment Variables: `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`.
3. Deploy. Pengaturan runtime PHP dan routing sudah ada di `vercel.json`.
4. Login, lalu ganti password semua akun contoh di menu **Pengguna**.

Batas ukuran foto di Vercel adalah sekitar 4 MB per upload.
