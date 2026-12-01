# Lab10Web — PHP OOP dan Framework Modular

Implementasi **Praktikum 10: PHP OOP dan Framework Modular** yang menerapkan pemrograman berorientasi objek (*class*, *object*, *constructor*, *visibility*, dan *class library* `Form` serta `Database`) dan mengintegrasikan proyek CRUD `data_barang` ke dalam arsitektur aplikasi modular (*Front Controller*, *Whitelist Routing*, *URL Rewrite*, dan *Template*).

## Kebutuhan Perangkat
- Web server dengan PHP dan Apache (XAMPP / Laragon) dengan `mod_rewrite` aktif dan `AllowOverride All`
- Database MySQL / MariaDB
- Browser (Chrome / Edge / Firefox)
- Code editor (Visual Studio Code) & Git

## Instalasi
1. Ekstrak folder `Lab10Web` ke direktori root web server (misalnya `C:\xampp\htdocs\Lab10Web`).
2. Pastikan aturan pada file `.htaccess` aktif (`RewriteBase /Lab10Web/`).
3. Jalankan service **Apache** dan **MySQL** melalui XAMPP/Laragon Control Panel.

## Konfigurasi Database
1. Pastikan database `latihan_1` dan tabel `data_barang` sudah tersedia (dapat diimpor dari `database.sql`).
2. Sesuaikan konfigurasi koneksi pada file `config.php`:
   ```php
   <?php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_1"
   ];
   ```

## Struktur Folder
```text
Lab10Web/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── README.md
├── assets/
│   └── css/
│       └── style.css
├── class/
│   ├── Database.php
│   ├── Form.php
│   ├── Mahasiswa.php
│   └── Mobil.php
├── gambar/
├── latihan/
│   ├── form_mahasiswa.php
│   └── uji_database.php
├── module/
│   └── barang/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## Daftar Route
- `http://localhost/Lab10Web/barang/index` — Menampilkan daftar data barang dan memproses aksi hapus (`?hapus=ID`)
- `http://localhost/Lab10Web/barang/tambah` — Menampilkan dan memproses form tambah data barang
- `http://localhost/Lab10Web/barang/ubah?id=ID` — Menampilkan dan memproses form ubah data barang
- Rute di luar daftar whitelist (misal `/Lab10Web/admin/rahasia`) — Menampilkan halaman `404`

## Langkah Pengujian
1. **Class & Object**: Buka `http://localhost/Lab10Web/class/Mobil.php` dan `http://localhost/Lab10Web/class/Mahasiswa.php` untuk memastikan property setiap object bersifat independen.
2. **Class Form**: Buka `http://localhost/Lab10Web/latihan/form_mahasiswa.php` untuk menguji pembuatan form dinamis berbagai tipe input (`text`, `password`, `date`, `radio`, `select`, `checkbox`, `textarea`) dan pengiriman `POST`.
3. **Class Database**: Buka `http://localhost/Lab10Web/latihan/uji_database.php` untuk memastikan koneksi `mysqli` via `config.php` berhasil.
4. **Routing & Template**: Akses `http://localhost/Lab10Web/barang/index` dan uji URL tidak terdaftar (misal `http://localhost/Lab10Web/admin/rahasia`) untuk memverifikasi respons `404`.
5. **Integrasi CRUD**: Uji tambah barang (beserta upload gambar), lihat daftar barang, ubah barang, dan hapus barang.

## Kendala dan Solusi
1. **URL tanpa `index.php` menghasilkan error 404 dari Apache**: Diatasi dengan mengaktifkan `mod_rewrite` pada Apache serta menyesuaikan `RewriteBase /Lab10Web/` di `.htaccess` agar sesuai nama folder proyek.
2. **Path gambar ganda (`gambar/gambar/...`) saat migrasi dari kode CRUD lama**: Diatasi dengan menormalisasi path penyimpanan gambar menjadi `gambar/<nama_file>` dan menampilkannya dengan prefix `/Lab10Web/`.
3. **Risiko SQL Injection pada query CRUD lama**: Diatasi dengan mengganti penggabungan string SQL langsung menjadi *prepared statement* (`prepare()` dan `bind_param()`) di dalam `class/Database.php`.
