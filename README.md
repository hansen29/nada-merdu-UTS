# Nada Merdu Studio — Sistem Informasi Studio Musik

Aplikasi web Sistem Informasi Manajemen Studio Musik berbasis **Laravel** dan **MySQL** untuk mengelola operasional studio latihan dan rekaman, mencakup autentikasi (Email & Google OAuth 2.0), pengaturan hak akses berbasis peran (*Admin* & *Staff*), manajemen ruangan, inventaris alat musik, transaksi booking anti-bentrok, sewa alat tambahan, struk booking, serta laporan pendapatan.

---

## Anggota Kelompok

- **Kelas:** TI.5B — S1 Teknik Informatika, Fakultas Teknologi Informasi, Universitas Adhirajasa Reswara Sanjaya (ARS University)

| No | Nama Lengkap | NIM | Peran |
|----|--------------|-----|-------|
| 1 | Ade Hanapi | 17231018 | Inisialisasi proyek Laravel, migrasi & seeder master, CRUD Ruangan Studio & Alat Musik |
| 2 | Muhamad Adri Rinjani | 17241025 | Modul Booking (anti-bentrok, sewa alat tambahan, detail/struk), Autentikasi & Google OAuth 2.0, Middleware Role, Dashboard, Laporan Pendapatan, & Desain UI Light Theme |

---

## Fitur Utama

- **Autentikasi & Google OAuth 2.0**: Login email/kata sandi, registrasi staf baru, logout, serta login menggunakan akun Google (`OAuth 2.0`).
- **Middleware & Hak Akses (`auth`, `role:admin`)**:
  - **Admin**: akses penuh semua modul, termasuk tambah/edit/hapus master Ruangan Studio dan Alat Musik.
  - **Staff**: akses Dashboard, pengelolaan Booking Studio, Laporan Pendapatan, serta tampilan *read-only* untuk Ruangan & Alat Musik.
- **Dashboard Ringkasan**: jadwal hari ini, booking menunggu konfirmasi, ketersediaan ruangan, pendapatan bulan berjalan, jadwal mendatang, dan daftar alat yang perlu pengecekan.
- **Manajemen Ruangan Studio (CRUD)**: kode ruangan, nama, kapasitas, tarif per jam, status (`available` / `maintenance`), dan deskripsi fasilitas.
- **Manajemen Alat Musik & Inventaris (CRUD)**: nama alat, kategori, penempatan ruangan, stok unit, tarif sewa tambahan per jam, dan kondisi (`baik` / `perlu_cek`).
- **Booking & Penyewaan Studio (CRUD + Detail/Struk)**:
  - Validasi **anti-bentrok jadwal** per ruangan, tanggal, dan rentang jam.
  - Pilihan **sewa alat musik tambahan** (relasi *many-to-many* `booking_instrument`) dengan kalkulasi estimasi total biaya otomatis.
  - Pencarian kode/nama/telepon, filter status & tanggal, aksi ubah status cepat (`pending` → `confirmed` → `completed` / `cancelled`), serta halaman detail & cetak struk.
- **Laporan Pendapatan**: filter rentang tanggal & ruangan, ringkasan kontribusi per ruangan, daftar transaksi valid, dan fitur cetak laporan.

---

## Teknologi

- **Backend**: PHP 8.3+, Laravel 13, Eloquent ORM
- **Database**: MySQL
- **Frontend**: Blade Template, Tailwind CSS

---

## Instalasi & Menjalankan Lokal

1. Clone repository dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/hansen29/nada-merdu-UTS.git
   cd nada-merdu-UTS
   ```
2. Install dependensi:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, generate key, lalu sesuaikan konfigurasi database MySQL & Google OAuth:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Konfigurasi Google OAuth di `.env` (opsional jika ingin menguji login Google):
   ```env
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI="http://localhost:8000/auth/google/callback"
   ```
4. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```
6. Buka `http://localhost:8000` di browser.

---

## Akun Demo (Seeder)

| Peran | Email | Kata Sandi |
|-------|-------|------------|
| Admin | `admin@nadamerdu.test` | `password` |
| Staff | `staff@nadamerdu.test` | `password` |
