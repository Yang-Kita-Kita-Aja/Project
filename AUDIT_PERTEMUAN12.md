# Gemes.in — Audit & Perbaikan Pertemuan 12

## Struktur dan pemasangan Laragon
1. Backup folder lama `C:\\laragon\\www\\project` dan export database `dbpwb` melalui phpMyAdmin.
2. Ekstrak folder `project` dari ZIP ini ke `C:\\laragon\\www\\` sehingga aplikasi berada di `C:\\laragon\\www\\project\\Project`.
3. Pastikan Apache dan MySQL Laragon berjalan.
4. Pastikan database `dbpwb` tersedia dan konfigurasi `application/config/database.php` sesuai dengan akun MySQL lokal.
5. Untuk database lama, jalankan **sekali saja** file `database/migration_meeting12_snapshot.sql` melalui phpMyAdmin setelah backup.
6. Buka `http://localhost/project/Project/`.

## Perubahan utama
- Route `/produk` sekarang membuka katalog, dan `/produk/{id}` tetap membuka detail produk.
- Form pencarian dan filter kategori dihubungkan ke katalog.
- Tombol “Lihat Semua Produk” dan navigasi footer menuju katalog.
- Tampilan produk memakai placeholder bila file gambar tidak ditemukan.
- Harga satuan disimpan saat checkout agar histori tidak berubah ketika harga katalog diedit.
- Checkout memakai transaksi database, mengunci stok saat pengecekan, dan rollback bila gagal.
- Penghapusan item keranjang memakai `keranjang_id`, bukan salah menghapus berdasarkan `id_keranjang_produk`.
- Upload bukti pembayaran menjadi status menunggu verifikasi; admin mengonfirmasi sebelum pengiriman.
- Tombol kembali pembayaran menuju histori pesanan.
- Error deprecation PHP lama disembunyikan dari tampilan development agar tidak memicu output sebelum session; error selain deprecation tetap ditampilkan dan dicatat.

## Hal yang perlu diuji langsung di Laragon
Pemeriksaan file statis tidak bisa membuktikan koneksi database, sesi login, izin folder, upload, atau alur browser.
- Beranda, carousel, gambar produk.
- `/produk`, pencarian, filter kategori, dan detail produk.
- Register/login pelanggan.
- Tambah/ubah/hapus keranjang.
- Checkout dengan stok cukup dan stok tidak cukup.
- Histori dua pesanan berbeda.
- Upload bukti, verifikasi admin, input nomor resi, dan tampilan histori pelanggan.

## Catatan
CodeIgniter yang ada di proyek adalah 3.1.11. PHP 8.2+ dapat memunculkan deprecation dari framework lama. File `index.php` sudah mengecualikan level deprecation, tetapi ini bukan pengganti upgrade framework. Jangan gunakan akun/password contoh untuk deployment publik.


## Audit tambahan dan perbaikan lanjutan
- Memperbaiki dua akses properti dinamis pada `system/libraries/Profiler.php` yang sebelumnya menyebabkan parse error PHP; seluruh 257 file PHP sekarang lolos `php -l` pada PHP 8.4.24.
- Menambahkan `application/cache/sessions/` agar session file driver memiliki direktori penyimpanan setelah ekstraksi ZIP baru.
- Menambahkan migrasi `database/migrations/migration_create_ongkir2422500012.sql` dan memasukkan definisi tabel ongkir ke `database/dbpwb_fixed.sql`, sehingga instalasi database baru tidak kehilangan tabel yang dipakai modul Admin Ongkir.
- Login admin dan pelanggan sekarang mendukung hash `password_hash()`/`password_verify()`. Akun lama dengan MD5 tetap dapat masuk; setelah login berhasil, hash lama otomatis ditingkatkan ke hash modern. Registrasi pelanggan baru langsung memakai hash modern.
- Pemeriksaan referensi aset statis menemukan semua 11 path aset yang dirujuk tersedia. File gambar contoh carousel juga ada pada folder `uploads/produk/`.
- Pemeriksaan route statis tidak menemukan controller/method yang hilang pada route aktif. Entri `errors/page_missing` yang sempat terdeteksi hanya berasal dari contoh komentar bawaan CodeIgniter.
- Tetap diperlukan uji runtime di Laragon untuk memastikan MySQL, konfigurasi PHP aktif, izin folder, alur upload, dan operasi transaksi sesuai database lokal.


## Perbaikan lanjutan berdasarkan 3 screenshot error
- Detail produk sekarang menangani kategori yang tidak ditemukan dan daftar gambar kosong; controller memberi fallback sehingga warning array offset null tidak muncul.
- Seed database menunjukkan produk ID 1 dan 3 memakai kategori ID 2 dan 3, sedangkan tabel `kategori` hanya berisi ID 5 dan 6. Migrasi menambahkan kategori 2 dan 3 tanpa mengubah kategori lain.
- Model detail pesanan memeriksa apakah kolom `harga_satuan` tersedia sebelum membuat query. Ini mencegah `Unknown column` pada database lama.
- Migrasi menambahkan kolom `harga_satuan` secara kondisional dan mengisi nilai lama dari harga produk saat ini.
- File migrasi: `database/migrations/migration_fix_product_category_and_order_price.sql`.
