# Dokumen Pengujian Fungsional

Tanggal uji: 22 Desember 2026. Diuji lewat browser dengan skrip otomatis, database MariaDB, dan data contoh.
Kolom Uji Ulang diisi setelah skenario dicoba di laptop masing-masing (XAMPP).

| No | Skenario | Backlog | Langkah | Hasil diharapkan | Hasil aktual | Status | Bukti | Uji ulang (nama, tanggal) |
|---|---|---|---|---|---|---|---|---|
| 1 | Kode inventaris duplikat | BL-04 | Admin menyimpan alat dengan kode JRG-001 yang sudah ada. | Validation menolak data. | Ditolak dengan pesan "Kode inventaris sudah digunakan.". Data tidak tersimpan. | Lulus | [lihat](bukti/uji-01.png) | |
| 2 | Jumlah inventaris negatif atau nol | BL-04 | Admin menyimpan alat dengan jumlah 0, lalu -3. | Validation menolak data. | Jumlah 0 dan -3 ditolak dengan pesan "Jumlah minimal 1.". Data tidak tersimpan. | Lulus | [lihat](bukti/uji-02.png) | |
| 3 | Peminjaman dengan stok tidak cukup | BL-07 | Peminjam mengajukan 99 unit dari stok 5. | Sistem mencegah proses yang melanggar aturan. | Jumlah 99 dari stok 5 ditolak dengan pesan stok tersedia. Pengajuan tidak tersimpan. | Lulus | [lihat](bukti/uji-03.png) | |
| 4 | Persetujuan bersamaan atas stok yang sama | BL-08 | Admin dan aslab menyetujui dua pengajuan berbeda pada waktu yang sama. Tiap pengajuan 5 unit dari stok 6. | Tidak terjadi alokasi ganda atau stok negatif. | Stok 6, dua pengajuan masing-masing 5 unit disetujui bersamaan. Hanya satu yang disetujui, satu lagi tetap Menunggu dengan pesan stok tidak cukup. Stok baik menjadi 1, tidak negatif. | Lulus | [lihat](bukti/uji-04.png) | |
| 5 | Transaksi berisi beberapa jenis alat | BL-07 | Mahasiswa mengajukan 4 Router dan 2 Switch dalam satu form. | Semua detail tersimpan pada transaksi yang sama. | Satu nomor transaksi (PJM-20261222-0001) menyimpan 2 jenis alat: Router 4 unit dan Switch 2 unit. Status Menunggu Persetujuan. | Lulus | [lihat](bukti/uji-05.png) | |
| 6 | Tanggal pengembalian lebih awal | BL-07 | Mengisi rencana kembali sebelum tanggal pinjam. | Validation menolak input. | Ditolak karena tanggal kembali lebih awal dari tanggal pinjam. Pengajuan tidak tersimpan. | Lulus | [lihat](bukti/uji-06.png) | |
| 7 | Pengembalian sebagian | BL-09 | Aslab mencatat 9 unit (melebihi sisa 4), lalu mencatat 2 unit. | Sisa pinjaman tercatat dan transaksi tetap aktif. | Dikembalikan 2 dari 4 Router. Sisa tercatat 2 Router dan 2 Switch, status Sebagian Dikembalikan. Pengembalian melebihi sisa juga ditolak. | Lulus | [lihat](bukti/uji-07.png) | |
| 8 | Pengembalian alat rusak | BL-09 | Aslab mencatat 1 unit rusak ringan dan 1 unit rusak berat. | Unit tidak masuk stok siap dipinjam. | 1 unit rusak ringan dan 1 unit rusak berat dicatat terpisah. Stok baik tetap 3 sehingga unit rusak tidak bisa dipinjam. | Lulus | [lihat](bukti/uji-08.png) | |
| 9 | Menghapus inventaris terkait transaksi aktif | BL-04 | Admin menghapus Switch yang masih dipinjam. | Sistem mencegah penghapusan langsung. | Penghapusan ditolak. Sistem menyarankan menonaktifkan alat lewat menu Edit. Data tetap ada. | Lulus | [lihat](bukti/uji-09.png) | |
| 10 | Akses halaman internal tanpa login | BL-06 | Membuka halaman internal langsung lewat URL. | Akses ditolak atau diarahkan ke login. | 9 halaman internal dibuka langsung lewat URL tanpa login. Semuanya diarahkan ke halaman login. | Lulus | [lihat](bukti/uji-10.png) | |
| 11 | Pengguna tanpa role yang sesuai | BL-06 | Aslab membuka halaman khusus admin lewat URL. | Sistem menolak akses di sisi server. | Aslab membuka kategori, lokasi, dan inventaris lewat URL. Server menolak dengan kode 403. Admin tetap bisa membukanya. | Lulus | [lihat](bukti/uji-11.png) | |
| 12 | Memfilter laporan | BL-10 | Memfilter status, nama, NIM, jenis peminjam, alat, dan rentang tanggal. | Data sesuai filter. | Dari 3 transaksi, filter status, nama, NIM, jenis peminjam, dan alat masing-masing menampilkan data yang cocok. Rentang tanggal tanpa transaksi menampilkan pesan kosong. | Lulus | [lihat](bukti/uji-12.png) | |
| 13 | Surat bebas lab saat ada tanggungan | BL-11 | Memeriksa mahasiswa yang alatnya belum kembali semua. | Penerbitan ditolak. | Penerbitan ditolak dan daftar alat yang belum kembali ditampilkan. Tidak ada surat tersimpan. | Lulus | [lihat](bukti/uji-13.png) | |
| 14 | Surat bebas lab setelah pemeriksaan berhasil | BL-11 | Mengembalikan semua alat, memeriksa ulang, lalu menerbitkan surat. | PDF dihasilkan dan catatan penerbitan tersimpan. | Setelah semua alat kembali, PDF terunduh dengan nomor 001/SBL/PTIK/XII/2026. Catatan penerbitan tersimpan dan tampil di daftar surat. | Lulus | [lihat](bukti/uji-14.png) | |
| 15 | Berkas upload tidak valid | BL-04 | Mengunggah file PDF sebagai foto, lalu gambar berukuran 3,9 MB. | Validation menolak berkas. | File PDF ditolak dengan pesan bahwa berkas harus berupa gambar JPG, JPEG, atau PNG. Gambar di atas 2 MB juga ditolak. Data tidak tersimpan. | Lulus | [lihat](bukti/uji-15.png) | |

## Temuan dan Perbaikan

| No | Temuan | Penyebab | Perbaikan | Skenario uji ulang |
|---|---|---|---|---|
| 1 | Halaman detail dan catat pengembalian menampilkan error 500. | Fungsi pengembalian belum ada di model Loan, dan nama file model LoanReturns.php tidak sama dengan nama class LoanReturn. | Fungsi ditambahkan dan nama file diperbaiki. | 7, 8 |
| 2 | Menghapus kategori yang masih dipakai menampilkan error 500. | Pengecekan pemakaian kategori belum diaktifkan. | Pengecekan diaktifkan dengan pesan penjelasan. | Diuji terpisah |
| 3 | Server menerima jumlah pinjam yang melebihi stok. | Controller memeriksa kolom stock, padahal kolomnya qty_baik. | Pengecekan memakai qty_baik dan status aktif alat. | 3 |
| 4 | Kategori awal tidak terisi saat instalasi. | File CategorySeeder tidak memiliki struktur class. | Seeder ditulis ulang. | Instalasi |
| 5 | Tombol Delete Account dan Save di halaman profil tidak terlihat. | Aturan CSS memberi latar putih pada tombol bertulisan putih. | Aturan CSS diperbaiki. | Diuji terpisah |
| 6 | Laporan belum memiliki filter nama, jenis peminjam, dan alat, serta belum menampilkan pengembalian aktual. | Query dan tampilan laporan belum memuat data tersebut. | Filter dan kolom ditambahkan. | 12 |
| 7 | Hasil cetak laporan dapat kosong. | Jendela cetak terbuka sebelum animasi halaman selesai. | Animasi dimatikan saat mencetak. | Diuji terpisah |
