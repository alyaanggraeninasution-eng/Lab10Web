
 Lab 10 - PHP OOP dan Framework Modular (pt.10)

 Deskripsi
Project ini dibuat untuk memenuhi Praktikum 10 mata kuliah Pemrograman Web. Project membahas konsep Object Oriented Programming (OOP) pada PHP dan penerapan framework modular sederhana.

 Kebutuhan
- XAMPP
- PHP
- MySQL
- Visual Studio Code
- Web Browser

 Instalasi
1. Salin folder project ke dalam folder `htdocs`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin.
4. Pastikan database `latihan1` tersedia.
5. Buka browser dan akses `http://localhost/lab10_php_oop/`.

 Konfigurasi Database
Konfigurasi database terdapat pada file `config.php`.

- Host: localhost
- Username: root
- Password: kosong
- Database: latihan1

 Struktur Folder
- `class/` : berisi class Form dan Database.
- `module/` : berisi modul artikel dan barang.
- `template/` : berisi header, sidebar, dan footer.
- `screenshot/` : berisi dokumentasi screenshot praktikum.
- `index.php` : halaman utama dan routing.
- `config.php` : konfigurasi database.

 Routing
Routing digunakan untuk mengakses halaman melalui parameter URL.

Route yang tersedia:
- artikel/index
- artikel/tambah
- artikel/ubah
- barang/index
- barang/tambah
- barang/ubah
- barang/hapus

 Pengujian
Pengujian dilakukan pada fitur CRUD barang, yaitu:
1. Menampilkan data barang.
2. Menambahkan data barang.
3. Mengubah data barang.
4. Menghapus data barang.

Pengujian routing juga dilakukan dengan mencoba alamat yang tidak terdaftar dan memastikan halaman 404 ditampilkan.

 Kendala dan Solusi
Kendala yang ditemukan selama praktikum adalah penyesuaian konfigurasi database dan perbaikan routing. Kendala diselesaikan dengan menyesuaikan nama database pada konfigurasi dan memeriksa daftar route yang tersedia.

README pt.11
Praktikum Pemrograman Web

Praktikum 10 – PHP OOP dan Framework Modular

Deskripsi
Praktikum ini membahas penerapan konsep Object-Oriented Programming (OOP) menggunakan PHP serta pembuatan aplikasi web modular.

Fitur
- Pengelolaan data artikel.
- Pengelolaan data barang.
- Koneksi database menggunakan PHP.
- Penerapan class, object, dan method.
- Struktur aplikasi modular.

Praktikum 11 – Autentikasi dan Manajemen Sesi

Deskripsi
Praktikum ini merupakan pengembangan dari Praktikum 10 dengan menambahkan fitur autentikasi pengguna dan manajemen sesi menggunakan PHP.

Fitur
- Registrasi pengguna.
- Validasi data registrasi.
- Login menggunakan email dan password.
- Password disimpan menggunakan password hashing.
- Logout pengguna.
- Manajemen session.
- Proteksi halaman yang memerlukan login.
- Pembatasan akses berdasarkan role pengguna.

Teknologi yang Digunakan
- PHP
- MySQL
- HTML
- CSS
- XAMPP
- Visual Studio Code

Struktur Folder

text
lab10_php_oop/
│
├── class/
│   ├── Database.php
│   ├── Form.php
│   └── auth.php
│
├── module/
│   ├── artikel/
│   ├── barang/
│   ├── auth/
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   │
│   └── dashboard/
│       └── index.php
│
├── template/
│   ├── header.php
│   └── sidebar.php
│
├── config.php
├── index.php
├── style.css
└── README.md


Konfigurasi Database

Database yang digunakan adalah `latihan1`.

Konfigurasi database terdapat pada file `config.php` dengan pengaturan:
- Host: localhost
- Username: root
- Password: kosong
- Database: latihan1

Tabel Users

Tabel `users` digunakan untuk menyimpan data pengguna dengan kolom:
- `id`
- `nama`
- `email`
- `password_hash`
- `role`

Password disimpan dalam bentuk hash, bukan teks biasa.

Daftar Route

| Route | Fungsi |
|---|---|
| `/auth/register` | Registrasi pengguna |
| `/auth/login` | Login pengguna |
| `/auth/logout` | Logout pengguna |
| `/dashboard/index` | Halaman dashboard |
| `/artikel/index` | Menampilkan artikel |
| `/artikel/tambah` | Menambahkan artikel |
| `/artikel/ubah` | Mengubah artikel |
| `/barang/index` | Menampilkan barang |
| `/barang/tambah` | Menambahkan barang |
| `/barang/ubah` | Mengubah barang |
| `/barang/hapus` | Menghapus barang |

Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Letakkan folder `lab10_php_oop` di dalam folder `htdocs`.
3. Pastikan database `latihan1` sudah tersedia di phpMyAdmin.
4. Pastikan tabel yang dibutuhkan sudah dibuat.
5. Buka browser.
6. Akses aplikasi melalui:
http://localhost/lab10_php_oop/


7. Untuk melakukan registrasi, buka:
http://localhost/lab10_php_oop/auth/register


8. Setelah registrasi, lakukan login menggunakan akun yang telah dibuat.

Pengujian

Pengujian aplikasi dilakukan melalui beberapa skenario:

1. Menampilkan halaman registrasi.
2. Memeriksa validasi data kosong dan email tidak valid.
3. Memeriksa validasi password minimal 8 karakter.
4. Memeriksa email yang sudah terdaftar.
5. Melakukan registrasi dengan data valid.
6. Memeriksa password hash pada database.
7. Menguji login dengan password salah.
8. Menguji login dengan akun yang benar.
9. Mengakses dashboard setelah login.
10. Menguji akses dashboard tanpa login.
11. Menguji fungsi logout.
12. Menguji pembatasan akses berdasarkan role.

Kesimpulan

Melalui Praktikum 10 dan Praktikum 11, aplikasi web PHP dikembangkan menggunakan konsep OOP dan struktur modular. Aplikasi juga dilengkapi dengan fitur autentikasi, manajemen sesi, keamanan password, serta pembatasan hak akses pengguna.