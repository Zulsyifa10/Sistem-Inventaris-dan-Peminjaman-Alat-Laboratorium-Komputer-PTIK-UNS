# Sistem Inventaris dan Peminjaman Alat Laboratorium Komputer PTIK UNS

Proyek mata kuliah Pemrograman Web Lanjut (UTS dan UAS).
Aplikasi web untuk mengelola inventaris alat laboratorium dan proses peminjamannya: pengajuan, persetujuan, pengembalian, laporan, dan surat keterangan bebas laboratorium.

## Anggota Kelompok

| Nama | Peran |
|---|---|
| Nadhira | Team Leader |
| Atikah | Anggota |

## Teknologi

Laravel, MySQL (XAMPP/phpMyAdmin), Blade, Tailwind CSS, Laravel Breeze (autentikasi), Spatie Laravel Permission (role), DomPDF (surat), Git/GitHub/SourceTree (Gitflow), Trello (Scrum).

## Fitur

- Autentikasi petugas dan pembagian hak akses berbasis role
- CRUD kategori, lokasi, dan inventaris (stok dibedakan per kondisi), pencarian dan filter
- Formulir pengajuan peminjaman publik (tanpa login), multi-alat
- Persetujuan atau penolakan pengajuan dengan perubahan stok yang aman
- Pengembalian sebagian dengan pencatatan kondisi alat
- Laporan riwayat peminjaman dan laporan inventaris dengan filter tanggal, peminjam, jenis peminjam, alat, dan status, siap cetak dengan kop UNS
- Dashboard ringkasan stok dan status peminjaman
- Penerbitan Surat Keterangan Bebas Laboratorium (PDF)

## Kebutuhan Sistem

- PHP 8.4.1 atau lebih baru (cek dengan `php -v`)
- Composer
- Node.js dan npm
- MySQL (XAMPP)
- Git

## Langkah Instalasi

1. Clone repository:
   ```
   git clone https://github.com/Zulsyifa10/Sistem-Inventaris-dan-Peminjaman-Alat-Laboratorium-Komputer-PTIK-UNS.git inventaris-lab
   cd inventaris-lab
   ```
2. Nyalakan **Apache** dan **MySQL** di XAMPP. Buka `http://localhost/phpmyadmin`, buat database kosong bernama `inventaris_lab` (collation `utf8mb4_unicode_ci`).
3. Pasang dependensi:
   ```
   composer install
   npm install
   npm run build
   ```
4. Siapkan konfigurasi:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
   Pastikan bagian database di `.env` seperti berikut (sesuaikan password jika MySQL Anda memakai password):
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventaris_lab
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Buat tabel dan data awal:
   ```
   php artisan migrate --seed
   ```
6. Hubungkan folder penyimpanan (untuk foto inventaris):
   ```
   php artisan storage:link
   ```
7. Jalankan aplikasi:
   ```
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.
8. Isi data alat pertama. Data awal hanya berisi akun, kategori, dan lokasi, jadi login sebagai admin lalu tambahkan alat di menu **Inventaris**. Setelah itu alat muncul di formulir peminjaman.

Untuk mengulang dari nol (data lokal akan terhapus): `php artisan migrate:fresh --seed`.

## Akun Contoh (khusus demo)

| Role | Email | Password |
|---|---|---|
| admin | admin@lab.test | password |
| aslab | aslab@lab.test | password |

Halaman login: `http://127.0.0.1:8000/login`. Formulir peminjaman publik: `http://127.0.0.1:8000/peminjaman`.

## Role dan Hak Akses (Spatie Laravel Permission)

| Role | Hak akses | Alasan |
|---|---|---|
| admin | Seluruh fitur: data master (kategori, lokasi, inventaris) dan semua proses peminjaman | Penanggung jawab laboratorium |
| aslab | Persetujuan, pengembalian, laporan, dan surat bebas lab. Tidak dapat mengubah data master | Petugas operasional harian |

Akses ditegakkan di sisi server melalui middleware `role` pada route, bukan hanya dengan menyembunyikan menu.

## Alur Status Peminjaman

`menunggu` > `disetujui` > `sebagian_dikembalikan` > `selesai` (atau `ditolak` dari `menunggu`).

Stok per alat dicatat per kondisi: baik (siap dipinjam), rusak ringan, rusak berat, dalam perbaikan, dan dipinjam. Alat yang dikembalikan dalam kondisi rusak tidak menambah stok siap pinjam.

## Alur Kerja Git (Gitflow)

- `main`: versi stabil (rilis)
- `develop`: gabungan seluruh fitur
- `feature/...`: satu fitur satu branch
- `release/...`: persiapan rilis, diberi tag versi

Pelacakan pekerjaan menggunakan Trello (tautan: https://trello.com/b/6uHHUQ9N/sistem-inventaris-lab-ptik-uns). Bukti penggunaan SourceTree ada di folder `docs/bukti`.

## Pengujian

15 skenario pengujian fungsional beserta hasil dan screenshot ada di [`docs/PENGUJIAN.md`](docs/PENGUJIAN.md).

