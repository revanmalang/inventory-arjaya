# Sistem Inventory PT. Arjaya Mukti Santosa

Aplikasi web untuk mencatat stok barang, barang masuk, dan permintaan barang antara departemen PPIC dan Produksi. Dibangun dengan Laravel 13, MySQL, Blade, dan PhpSpreadsheet untuk export Excel.

Stok tidak bisa diedit langsung. Setiap perubahan stok lewat transaksi IN atau OUT, jadi angka stok selalu cocok dengan riwayatnya dan bisa diaudit.

## Tampilan Halaman Admin

![Dashboard admin bagian atas: ringkasan pengguna, pendaftaran, permintaan, jenis barang, stok menipis, grafik pergerakan stok 14 hari, dan jumlah pengguna per departemen](docs/screenshots/admin-dashboard-1.png)

![Dashboard admin bagian bawah: barang paling banyak diminta, daftar stok menipis, dan aktivitas terakhir](docs/screenshots/admin-dashboard-2.png)

Dashboard admin merangkum kondisi sistem dalam satu halaman: jumlah pengguna, pendaftaran yang menunggu, permintaan pending, barang dengan stok menipis, grafik barang masuk dan keluar 14 hari terakhir, barang yang paling sering diminta, serta aktivitas terbaru.

Di menu **Pengguna**, admin menambah akun, mengubah data, mereset password, mengaktifkan atau menonaktifkan akun, dan menghapus pengguna. Admin tidak bisa menonaktifkan atau menghapus akunnya sendiri.

Akun baru dari halaman **Daftar** berstatus Menunggu dan belum bisa dipakai login. Admin menyetujuinya di menu **Pendaftaran** sambil menentukan departemennya, atau menolaknya.

Menu **Log Aktivitas** mencatat login, percobaan login gagal, logout, perubahan data barang dan pengguna, barang masuk, permintaan, serta keputusan persetujuan. Log bisa disaring berdasarkan tanggal, jenis aktivitas, dan kata kunci.

## Alur Kerja

PPIC menambah barang dan mencatat barang masuk. Stok bertambah dan tercatat sebagai transaksi IN. Produksi mengajukan permintaan barang dengan status Pending, dan stok belum berubah pada tahap ini.

PPIC lalu memeriksa permintaan. Kalau disetujui, stok berkurang dan tercatat sebagai transaksi OUT. Kalau stok tidak cukup, sistem menolak persetujuan. Kalau PPIC menolak permintaan, stok tetap.

Semua riwayat bisa dilihat di menu Laporan & Riwayat, disaring berdasarkan tanggal dan nama barang, lalu diekspor ke Excel.

## Hak Akses

| Fitur | Admin | PPIC | Produksi |
|---|:---:|:---:|:---:|
| Melihat data barang dan laporan | Ya | Ya | Ya |
| Export laporan ke Excel | Ya | Ya | Ya |
| Tambah, ubah, hapus barang | - | Ya | - |
| Mencatat barang masuk (IN) | - | Ya | - |
| Mengajukan permintaan barang | - | - | Ya |
| Menyetujui atau menolak permintaan | - | Ya | - |
| Kelola pengguna, pendaftaran, log aktivitas | Ya | - | - |

Pembatasan dicek di server lewat middleware, bukan hanya dengan menyembunyikan menu. Halaman yang dibuka tanpa hak akses akan menampilkan 403.

## Menjalankan di Komputer Lokal

Kebutuhan: PHP 8.3 atau lebih baru, Composer, dan MySQL (misalnya dari XAMPP). Ekstensi PHP `zip`, `gd`, `mbstring`, `pdo_mysql`, `fileinfo`, dan `openssl` harus aktif.

```
git clone https://github.com/revanmalang/inventory-arjaya.git
cd inventory-arjaya
composer install
copy .env.example .env
php artisan key:generate
```

Di Linux atau macOS, ganti `copy` dengan `cp`.

Buat database `inventory_arjaya` di MySQL, lalu ubah bagian berikut di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_arjaya
DB_USERNAME=root
DB_PASSWORD=
APP_TIMEZONE=Asia/Jakarta
```

Buat tabel beserta data awal, lalu jalankan aplikasi:

```
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Demo

| Username | Password | Departemen |
|---|---|---|
| admin | admin123 | Admin |
| ppic | ppic123 | PPIC |
| produksi | produksi123 | Produksi |

Akun ini dibuat oleh seeder untuk keperluan demo. Ganti password sebelum aplikasi dipakai sungguhan.
