# Sistem Inventaris dan Peminjaman Alat Laboratorium Komputer PTIK UNS

Proyek mata kuliah Pemrograman Web Lanjut (UTS dan UAS).
Aplikasi web untuk mengelola inventaris alat laboratorium dan proses peminjamannya: pengajuan, persetujuan, pengembalian, laporan, dan surat keterangan bebas laboratorium.

## Anggota Kelompok

| Nama | Peran |
|---|---|
| Nadhira Zulsyifa S. | Team Leader |
| Atikah Salsabila | Anggota |

## Teknologi

Laravel, MySQL (XAMPP/phpMyAdmin), Blade, Tailwind CSS, Laravel Breeze (autentikasi), Spatie Laravel Permission (role), DomPDF (surat), Git/GitHub/SourceTree (Gitflow), Trello (Scrum).

## Fitur

- Autentikasi petugas dan pembagian hak akses berbasis role
- CRUD kategori, lokasi, dan inventaris (stok dibedakan per kondisi), pencarian dan filter
- Formulir pengajuan peminjaman publik (tanpa login), multi-alat
- Persetujuan atau penolakan pengajuan dengan perubahan stok yang aman
- Pengembalian sebagian dengan pencatatan kondisi alat
- Laporan riwayat peminjaman dan laporan inventaris dengan filter
- Penerbitan Surat Keterangan Bebas Laboratorium (PDF)

## Kebutuhan Sistem

PHP sesuai versi Laravel yang dipakai, Composer, Node.js dan npm, MySQL (XAMPP), Git.

## Langkah Instalasi

1. Clone repository:
   ```
   git clone <URL-REPOSITORY> inventaris-lab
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

Untuk mengulang dari nol (data lokal akan terhapus): `php artisan migrate:fresh --seed`.

## Akun Contoh (khusus demo)

## Role dan Hak Akses

Aplikasi memakai paket Spatie Laravel Permission dengan dua role.

| Role | Hak akses | Alasan pembagian |
| --- | --- | --- |
| `admin` | Seluruh fitur: data master (kategori, lokasi, inventaris) dan semua proses peminjaman | Penanggung jawab lab yang mengelola data dan kebijakan |
| `aslab` | Proses operasional: persetujuan, pengembalian, laporan, dan surat bebas lab. Tidak dapat mengubah data master | Petugas harian yang melayani peminjaman tanpa risiko mengubah data master |

Halaman data master hanya dapat dibuka oleh `admin`. Jika `aslab` membuka alamatnya langsung lewat URL, sistem menampilkan halaman 403 (akses ditolak). Pengunjung yang belum login akan diarahkan ke halaman login.

Pengajuan peminjaman oleh peminjam (mahasiswa, dosen, staf) berupa formulir publik dan tidak memerlukan login.

## Akun Contoh

Akun berikut dibuat otomatis oleh seeder dan **khusus untuk demo**. Jangan dipakai di lingkungan produksi.

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@lab.test` | `password` |
| Aslab | `aslab@lab.test` | `password` |

Untuk membuat ulang akun dan role dari awal, jalankan:

```
php artisan migrate:fresh --seed
```

Perintah ini menghapus seluruh isi database lokal lalu membuatnya kembali.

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

Pelacakan pekerjaan menggunakan Trello (tautan: ISI-TAUTAN-TRELLO). Bukti penggunaan SourceTree ada di folder `docs/bukti`.

## Pengujian

Skenario dan hasil pengujian ada di `docs/PENGUJIAN.md`.
