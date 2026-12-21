# Sistem Informasi Percetakan — Laravel 13

Aplikasi ini dibuat mengikuti struktur antarmuka Project 8 (sidebar, navbar, tabel Bootstrap, form CRUD, dan login), dengan topik percetakan serta database sesuai ERD pada PDF Quiz PBWL Lanjutan.

## Fitur

- Login dan logout administrator menggunakan tabel `tb_users`.
- Dashboard ringkasan pelanggan, layanan, transaksi, dan total nilai transaksi.
- CRUD pelanggan (`tb_pelanggan`).
- CRUD layanan percetakan (`tb_layanan`).
- CRUD transaksi (`tb_transaksi`) dengan relasi pelanggan dan layanan.
- Total transaksi dihitung otomatis: jumlah cetak × harga layanan per lembar.
- Validasi form, pencarian, pagination, konfirmasi hapus, dan notifikasi.

## Persyaratan

- PHP 8.3 atau lebih baru (XAMPP PHP 8.3.36 memenuhi syarat Laravel 13).
- Composer 2.
- MySQL / MariaDB dari XAMPP.
- Ekstensi PHP yang dibutuhkan Laravel, termasuk PDO MySQL, Mbstring, OpenSSL, Tokenizer, XML, Ctype, Fileinfo, dan DOM.

## Instalasi di Windows + XAMPP

1. Ekstrak folder `sistem-percetakan` ke `C:\xampp83baru\htdocs\sistem-percetakan`.
2. Start **Apache** dan **MySQL** dari XAMPP.
3. Buka terminal pada folder project:

   ```powershell
   cd C:\xampp83baru\htdocs\sistem-percetakan
   ```

4. Salin file environment:

   ```powershell
   copy .env.example .env
   ```

5. Install dependency Laravel 13. Karena paket dikunci pada `^13.0`, Composer akan menyelesaikan dependency Laravel 13 yang cocok dengan PHP 8.3:

   ```powershell
   composer update
   ```

   Tunggu hingga selesai. Periksa versi dengan `php artisan --version` dan pastikan tertulis Laravel Framework 13.x.

6. Buat database sesuai instruksi dosen:
   - Buka `http://localhost/phpmyadmin`.
   - Buka file `database/sql/percetakan_db.sql` di VS Code.
   - Salin seluruh query dan jalankan melalui tab **SQL** phpMyAdmin.
   - Pastikan database `percetakan_db` beserta empat tabel `tb_pelanggan`, `tb_layanan`, `tb_transaksi`, dan `tb_users` sudah terbentuk.

7. Pastikan konfigurasi `.env` sesuai MySQL lokal:

   ```env
   APP_NAME="Sistem Informasi Percetakan"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=percetakan_db
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

   Sesuaikan `DB_PASSWORD` jika MySQL kamu menggunakan password.

8. Buat application key dan bersihkan cache:

   ```powershell
   php artisan key:generate
   php artisan optimize:clear
   ```

9. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

10. Buka `http://127.0.0.1:8000`.

## Akun login awal

- Username: `admin`
- Password: `admin12345`

Ganti password awal setelah aplikasi dipakai.

## Alternatif membuat tabel dengan migration Laravel

Jika memilih migration Laravel, jangan jalankan file SQL di phpMyAdmin. Buat database kosong bernama `percetakan_db`, atur `.env`, kemudian jalankan:

```powershell
php artisan migrate --seed
```

**Jangan menggabungkan dua metode pembuatan tabel.** Jika query SQL sudah dieksekusi melalui phpMyAdmin, jangan jalankan `php artisan migrate` karena tabel sudah dibuat. Cara SQL phpMyAdmin adalah cara yang sesuai dengan instruksi nomor 1 pada soal.

## Struktur database dan pemetaan kolom

Nama tabel dan kolom mengikuti ERD pada halaman 1 PDF dosen:

- `tb_pelanggan`: `pel_id`, `pel_nama`, `pel_alamat`, `pel_hp`.
- `tb_layanan`: `lay_id`, `lay_jenis`, `lay_harga`.
- `tb_transaksi`: `trans_id`, `trans_id_pelanggan`, `trans_id_layanan`, `trans_tgl_masuk`, `trans_tgl_selesai`, `trans_berat`, `trans_total`.
- `tb_users`: `user_id`, `user_name`, `user_password`, `user_namalengkap`, `user_aktif`.

Karena topik aplikasi adalah percetakan sedangkan ERD dosen memakai nama kolom `trans_berat`, aplikasi menampilkan kolom tersebut sebagai **Jumlah Cetak (lembar)**. Nama kolom di database tidak diubah. `trans_total` dihitung di sisi server dari jumlah lembar dikalikan harga layanan.

Relasi transaksi:
- `trans_id_pelanggan` → `tb_pelanggan.pel_id`.
- `trans_id_layanan` → `tb_layanan.lay_id`.

Pelanggan atau layanan yang sudah dipakai transaksi tidak dapat dihapus sebelum transaksi terkait dihapus, untuk menjaga integritas relasi.
