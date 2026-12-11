# ReWear

ReWear adalah marketplace tukar tambah barang. Pengguna dapat memasang barang, mengajukan pertukaran, berkomunikasi lewat chat, dan melihat pencatatan donasi. Panel admin mengelola pengguna, barang, transaksi, pengaduan, dan penyaluran donasi.

## Teknologi

- PHP 8.2 atau lebih baru dan Laravel 12 (versi framework dikunci di `composer.lock`).
- MySQL untuk database aplikasi; tes memakai SQLite in-memory.
- Blade untuk halaman server-rendered, Vite untuk asset, dan JavaScript/CSS proyek.

Di Windows, gunakan PHP Herd yang memenuhi versi minimum. PHP XAMPP 8.0 tidak memenuhi kebutuhan aplikasi.

## Menjalankan secara lokal

1. Pasang dependency PHP dan JavaScript:

   ```powershell
   composer install
   npm install
   ```

2. Salin `.env.example` menjadi `.env`, lalu atur koneksi database MySQL.

3. Siapkan aplikasi dan database:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

   Seeder membuat kategori dan akun demo hanya di environment `local` atau `testing`. Ganti password akun demo sebelum digunakan bersama orang lain.

4. Jalankan server Laravel dan Vite:

   ```powershell
   $env:Path = "$env:USERPROFILE\.config\herd-lite\bin;" + $env:Path
   composer run dev
   ```

   Pastikan `php -v` menunjukkan PHP Herd atau PHP lain versi 8.2+.

5. Untuk pemeriksaan:

   ```powershell
   php artisan test --compact
   npm run build
   ```

## Peran dan halaman

| Peran | Fitur |
| --- | --- |
| Tamu | Beranda, katalog, detail barang, wishlist sesi, donasi, dan FAQ bantuan |
| Pengguna | Profil, unggah barang, pengajuan, chat, checkout, transaksi, dan pengaduan |
| Admin | Dashboard, manajemen pengguna/barang/transaksi, pengaduan, serta pencatatan penyaluran donasi |

Halaman utama:

- `/` — beranda
- `/katalog` — katalog barang
- `/daftar` dan `/login` — akun
- `/dashboard`, `/pengajuan`, `/chat`, `/transaksi`, `/profil` — area pengguna
- `/bantuan` — FAQ, pengiriman pengaduan, dan riwayat pengaduan milik pengguna yang masuk
- `/donasi` — ringkasan dana terkumpul dan tersalurkan
- `/admin` — panel admin; semua route `/admin/*` memerlukan akun admin

## Alur pertukaran dan donasi

1. Pengguna mengunggah barang dan calon penukar mengirim pengajuan dengan barang tawaran serta uang tambahan bila ada.
2. Setelah tawaran disetujui, pengaju mengisi alamat, kode pos, nomor HP, dan berat kedua paket. Profil pemilik barang yang diminta juga harus memiliki alamat, kode pos, dan nomor HP.
3. Biteship menghitung ongkir dua arah. Pengaju memilih kurir untuk setiap paket dan membayar gabungan ongkir, uang tambahan, biaya proteksi, serta donasi melalui Midtrans Snap.
4. Status pembayaran hanya berubah menjadi berhasil setelah notifikasi Midtrans dengan signature valid. Sesudah itu ReWear membuat dua order Biteship dan menerima pembaruan status/resi melalui webhook.
5. Admin hanya dapat menyelesaikan transaksi berbayar setelah kedua paket berstatus terkirim. Donasi adalah 5% dari uang tambahan, kedua ongkir, dan biaya proteksi; dana baru dihitung tersalurkan setelah admin mencatat penerima dan bukti.
6. Transaksi yang dibatalkan tidak dihitung sebagai donasi terkumpul.

Pengaduan tersimpan dengan status `Menunggu`, dapat ditindaklanjuti admin menjadi `Diproses` atau `Selesai`, dan riwayat pengguna hanya menampilkan pengaduan miliknya.

## Konfigurasi pembayaran dan kurir

Salin variabel berikut ke `.env` dan isi key sandbox dari dashboard masing-masing provider:

```dotenv
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false

BITESHIP_API_KEY=
BITESHIP_BASE_URL=https://api.biteship.com/v1
BITESHIP_COURIERS=jne,jnt,sicepat,tiki,pos
BITESHIP_WEBHOOK_HEADER=X-ReWear-Webhook-Key
BITESHIP_WEBHOOK_SECRET=
```

Atur URL webhook Midtrans ke `https://<domain>/webhooks/midtrans`. Di dashboard Biteship, daftarkan `https://<domain>/webhooks/biteship`, event `order.status`, `order.price`, dan `order.waybill_id`, lalu atur header key dan secret yang sama dengan `BITESHIP_WEBHOOK_HEADER` dan `BITESHIP_WEBHOOK_SECRET`. Webhook memerlukan domain HTTPS yang dapat dijangkau dari internet; server lokal saja tidak cukup. API Order Biteship production juga harus diaktifkan dan saldo akun mencukupi.

Integrasi belum dapat dipastikan live sampai kredensial, URL webhook publik, dan akun provider dikonfigurasi. Order kurir yang gagal dibuat setelah pembayaran perlu dicoba ulang admin setelah penyebabnya diperbaiki. Refund tidak dilakukan otomatis; admin tidak dapat membatalkan transaksi dengan pembayaran aktif/berhasil sebelum refund diproses di Midtrans.

Sebelum deployment, gunakan kredensial database dan akun admin yang aman, set `APP_DEBUG=false`, gunakan HTTPS, dan simpan seluruh secret di environment server—jangan commit `.env`.
