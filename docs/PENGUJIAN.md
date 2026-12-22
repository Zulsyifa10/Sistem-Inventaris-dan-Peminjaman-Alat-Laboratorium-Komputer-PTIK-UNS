# Dokumen Pengujian Fungsional

Tanggal uji: 22 Desember 2026. Diuji lewat browser dengan skrip otomatis, database SQLite, dan data contoh.
Kolom Uji Ulang diisi setelah skenario dicoba di laptop dengan MySQL (XAMPP).

| No | Skenario | Backlog | Langkah | Hasil diharapkan | Hasil aktual | Status | Bukti | Uji ulang (nama, tanggal) |
|---|---|---|---|---|---|---|---|---|
| 1 | Login | BL-06 | Login dengan password salah, lalu login benar sebagai admin dan aslab. | Password salah ditolak. Login benar masuk ke dashboard. | Password salah ditolak dengan pesan kesalahan. Admin dan aslab masuk ke dashboard. | Lulus | [lihat](bukti/uji-01.png) | |
| 2 | Hak akses role | BL-06 | Aslab membuka kategori, lokasi, dan inventaris. Dashboard dibuka tanpa login. | Aslab ditolak (403). Tanpa login diarahkan ke halaman login. | Aslab mendapat kode 403 pada kategori, lokasi, dan inventaris. Tanpa login diarahkan ke halaman login. | Lulus | [lihat](bukti/uji-02.png) | |
| 3 | CRUD kategori | BL-02 | Admin menambah, mengubah, lalu menghapus kategori. | Setiap langkah berhasil dan menampilkan pesan sukses. | Kategori berhasil ditambah, diubah, dan dihapus. Pesan sukses muncul di setiap langkah. | Lulus | [lihat](bukti/uji-03.png) | |
| 4 | CRUD lokasi | BL-03 | Admin menambah, mengubah, lalu menghapus lokasi. | Setiap langkah berhasil dan menampilkan pesan sukses. | Lokasi berhasil ditambah, diubah, dan dihapus. Pesan sukses muncul di setiap langkah. | Lulus | [lihat](bukti/uji-04.png) | |
| 5 | Tambah dan cari inventaris | BL-04 | Admin menambah 3 alat, mencari "router", lalu memfilter kategori Proyektor. | Alat tersimpan. Pencarian dan filter hanya menampilkan data yang cocok. | 3 alat berhasil ditambahkan. Pencarian "router" menampilkan 1 alat, filter kategori Proyektor menampilkan 1 alat. | Lulus | [lihat](bukti/uji-05.png) | |
| 6 | Validasi input | BL-05 | Menyimpan kode inventaris yang sudah ada dan nama kategori kosong. | Input ditolak dengan pesan kesalahan dan data tidak tersimpan. | Kode ganda ditolak ("Kode inventaris sudah digunakan."), nama kosong ditolak ("Nama kategori wajib diisi."). Data tidak tersimpan. | Lulus | [lihat](bukti/uji-06.png) | |
| 7 | Hapus data yang dipakai | BL-02, BL-03 | Menghapus kategori dan lokasi yang masih dipakai inventaris. | Penghapusan ditolak dengan pesan penjelasan. | Kategori dan lokasi tidak terhapus. Muncul pesan "tidak dapat dihapus karena masih dipakai oleh inventaris". | Lulus | [lihat](bukti/uji-07.png) | |
| 8 | Pengajuan peminjaman | BL-07 | Mahasiswa mengisi form tanpa login dengan 2 jenis alat. | Pengajuan tersimpan, nomor transaksi muncul, status Menunggu Persetujuan. | Pengajuan tanpa login tersimpan dengan nomor PJM-20261222-0001, 2 alat, status Menunggu Persetujuan. | Lulus | [lihat](bukti/uji-08.png) | |
| 9 | Validasi pengajuan | BL-07 | Mengajukan jumlah melebihi stok, lalu tanggal kembali sebelum tanggal pinjam. | Keduanya ditolak dan tidak ada pengajuan tersimpan. | Jumlah 99 dari stok 5 ditolak, tanggal kembali sebelum tanggal pinjam ditolak. Tidak ada pengajuan baru tersimpan. | Lulus | [lihat](bukti/uji-09.png) | |
| 10 | Persetujuan | BL-08 | Aslab menyetujui pengajuan (Router 4, Switch 2). | Status Disetujui. Stok baik berkurang dan stok dipinjam bertambah. | Status menjadi Disetujui. Router: baik 10 menjadi 6, dipinjam 0 menjadi 4. Switch: baik 5 menjadi 3, dipinjam 2. | Lulus | [lihat](bukti/uji-10.png) | |
| 11 | Penolakan | BL-08 | Aslab menolak pengajuan dengan alasan. | Status Ditolak, alasan tersimpan, stok tidak berubah. | Status menjadi Ditolak, alasan tersimpan dan tampil di detail. Stok tidak berubah. | Lulus | [lihat](bukti/uji-11.png) | |
| 12 | Pengembalian sebagian | BL-09 | Mengembalikan melebihi sisa, lalu mengembalikan 2 baik dan 1 rusak ringan. | Jumlah berlebih ditolak. Status Sebagian Dikembalikan, stok masuk sesuai kondisi. | Pengembalian melebihi sisa ditolak. Setelah 2 baik dan 1 rusak ringan dicatat, status Sebagian Dikembalikan. Router: baik 8, rusak ringan 1, dipinjam 1. | Lulus | [lihat](bukti/uji-12.png) | |
| 13 | Pengembalian lengkap | BL-09 | Mengembalikan seluruh sisa alat. | Status Selesai dan stok dipinjam kembali 0. Alat rusak tidak masuk stok baik. | Status menjadi Selesai. Router: baik 9, rusak ringan 1, dipinjam 0. Switch: baik 5, dipinjam 0. | Lulus | [lihat](bukti/uji-13.png) | |
| 14 | Laporan | BL-10 | Membuka laporan, memfilter status dan tanggal, lalu membuka mode cetak. | Data sesuai filter dan mode cetak terbuka. | Tanpa filter 2 transaksi, filter Ditolak 1 transaksi, periode kosong menampilkan pesan. Laporan inventaris 3 alat. Mode cetak terbuka. | Lulus | [lihat](bukti/uji-14.png) | |
| 15 | Surat bebas lab | BL-11 | Memeriksa mahasiswa saat masih meminjam, lalu setelah semua alat kembali. | Surat ditolak saat ada tanggungan, lalu terbit sebagai PDF. | Saat masih ada pinjaman surat ditolak. Setelah semua kembali, PDF terunduh dengan nomor 001/SBL/PTIK/XII/2026. | Lulus | [lihat](bukti/uji-15.png) | |

## Temuan dan Perbaikan

| No | Temuan | Penyebab | Perbaikan | Skenario uji ulang |
|---|---|---|---|---|
| 1 | Halaman detail dan catat pengembalian menampilkan error 500. | Fungsi pengembalian belum ada di model Loan, dan nama file model LoanReturns.php tidak sama dengan nama class LoanReturn. | Fungsi ditambahkan dan nama file diperbaiki. | 12, 13 |
| 2 | Menghapus kategori yang masih dipakai menampilkan error 500. | Pengecekan pemakaian kategori belum diaktifkan. | Pengecekan diaktifkan dengan pesan penjelasan. | 7 |
| 3 | Server menerima jumlah pinjam yang melebihi stok. | Controller memeriksa kolom stock, padahal kolomnya qty_baik. | Pengecekan memakai qty_baik dan status aktif alat. | 9 |
| 4 | Kategori awal tidak terisi saat instalasi. | File CategorySeeder tidak memiliki struktur class. | Seeder ditulis ulang. | Instalasi |
| 5 | Tombol Delete Account dan Save di halaman profil tidak terlihat. | Aturan CSS memberi latar putih pada tombol bertulisan putih. | Aturan CSS diperbaiki. | Diuji terpisah |
