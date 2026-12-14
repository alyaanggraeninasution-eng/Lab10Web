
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
- `screenshoot pt.10`, `screenshoot pt..11`, `screenshoot pt.12` : berisi dokumentasi screenshot praktikum.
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

---

# README pt.12

## Praktikum 12 – Integrasi API dan Web Dinamis (REST API, JSON, Fetch/AJAX)

### Deskripsi
Pengembangan lanjutan dari project Praktikum 10 dan 11 (project yang sama, tanpa aplikasi baru). Ditambahkan REST API untuk artikel, halaman frontend yang memakai Fetch API, dan perlindungan autentikasi + CSRF pada endpoint tulis. CRUD, routing, template, dan autentikasi sebelumnya tetap berjalan.

### File Baru / Diubah
| File | Keterangan |
|---|---|
| `api/artikel.php` | **Baru.** Endpoint REST API artikel (JSON murni). |
| `assets/js/artikel-api.js` | **Baru.** Fetch GET, POST, PUT, DELETE dan tampilan loading/empty/error state. |
| `module/artikel/api-demo.php` | **Baru.** Halaman demo pemanggil API. |
| `database.sql` | **Baru.** Pembuatan tabel `artikel`. |
| `class/Database.php` | Ditambah method publik `getAllArticles`, `getArticleById`, `insertArticle`, `updateArticle`, `deleteArticle` (properti `$conn` tetap `protected`). |
| `index.php` | Route `artikel/api-demo` didaftarkan pada whitelist. |
| `template/sidebar.php`, `style.css` | Menu "Demo API Artikel" dan gaya daftar artikel. |

### Cara Menjalankan
1. Jalankan Apache dan MySQL (XAMPP), letakkan folder `lab10_php_oop` di `htdocs`.
2. Pada phpMyAdmin, pilih database `latihan1` lalu jalankan isi `database.sql` (membuat tabel `artikel`).
3. Buka `http://localhost/lab10_php_oop/artikel/api-demo` (halaman demo) atau `http://localhost/lab10_php_oop/api/artikel.php` (JSON).
4. Untuk menyimpan/mengubah/menghapus artikel, login dahulu di `http://localhost/lab10_php_oop/auth/login`.

### Endpoint
Base URL: `http://localhost/lab10_php_oop/api/artikel.php`

| Method | URL | Auth | Sukses | Keterangan |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Tidak | 200 | Daftar artikel (array kosong jika belum ada) |
| GET | `/api/artikel.php?id=5` | Tidak | 200 | Satu artikel; 404 jika tidak ada, 400 jika ID tidak valid |
| POST | `/api/artikel.php` | Login + CSRF | 201 | Menambah artikel |
| PUT | `/api/artikel.php?id=5` | Login + CSRF | 200 | Mengganti artikel (`judul` dan `isi` wajib) |
| PATCH | `/api/artikel.php?id=5` | Login + CSRF | 200 | Mengubah sebagian (`judul` dan/atau `isi`) |
| DELETE | `/api/artikel.php?id=5` | Login + CSRF | 200 | Menghapus artikel |
| lainnya | – | – | 405 | Header `Allow` berisi method yang didukung |

### Format Request dan Response
Request POST / PUT:
```json
{ "judul": "Belajar API", "isi": "REST API dengan PHP dan Fetch" }
```
Header: `Content-Type: application/json` dan (method tulis) `X-CSRF-Token: <token>`.

Response GET 200:
```json
{ "success": true, "data": [ { "id": 1, "judul": "Belajar API", "isi": "..." } ] }
```
Response POST 201:
```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 1 }
```
Response error (semua JSON, bukan HTML/redirect):
```json
{ "success": false, "message": "Judul dan isi wajib diisi" }
```

| Status | Kondisi |
|---|---|
| 400 | Judul/isi kosong, ID tidak valid, atau body bukan JSON valid |
| 401 | Belum login |
| 403 | Token CSRF tidak valid |
| 404 | Artikel dengan ID tersebut tidak ada |
| 405 | Method tidak didukung |
| 500 | Kesalahan server / database (pesan umum, detail hanya di `error_log`) |

### Autentikasi dan Keamanan
- Method tulis (POST/PUT/PATCH/DELETE) memakai session login Praktikum 11 (`$_SESSION["user"]`); tanpa login endpoint membalas **401 JSON**, bukan redirect.
- Perlindungan **CSRF**: token acak disimpan di session saat halaman demo dibuka dan dikirim lewat header `X-CSRF-Token`; server membandingkan dengan `hash_equals()`. Untuk uji lewat Postman, ambil token dari atribut `data-csrf` pada halaman demo setelah login dan sertakan cookie `PHPSESSID`.
- Validasi input di server, prepared statement untuk semua query, `Content-Type: application/json; charset=utf-8`, tidak ada detail exception yang dikirim ke client.
- Data ditampilkan di frontend memakai `textContent`, sehingga karakter HTML tidak dieksekusi.
- Otorisasi: seluruh pengguna yang login boleh mengelola artikel (sama seperti CRUD modul artikel pada Praktikum 10–11).

### Pengujian (screenshot pada folder `screenshoot pt.12`)
| No | Skenario | Hasil | Screenshot |
|---|---|---|---|
| 1 | GET endpoint artikel | 200 + JSON | `01`, `10` |
| 2 | GET saat tabel kosong | `data: []`, tampil "Belum ada artikel." | `01`, `02` |
| 3 | POST tanpa judul/isi | 400 + pesan validasi | `05` |
| 4 | POST tanpa login | 401 JSON | `03` |
| 5 | POST valid setelah login | 201, data tersimpan | `06`, `20` |
| 6 | Method tidak didukung | 405 | `21` |
| 7 | Database tidak tersedia | 500 pesan umum | `13`, `14` |
| 8 | Fetch gagal jaringan | Pesan error di halaman | `12` |
| 9 | Data berisi karakter HTML | Tampil sebagai teks | `07` |
| Pengayaan | PUT dan DELETE | 200, data berubah/terhapus | `08`, `09` |
| Regresi | Dashboard, barang, artikel, login tetap berjalan | OK | `15`–`18` |
| Dokumentasi | Request dan response semua pengujian | Tabel Network | `19` |

### Kendala dan Debugging
1. **`$conn` bersifat `protected`** sehingga contoh modul (`$db->conn->query(...)`) tidak bisa dipakai. Solusi: menambah method publik pada `Database.php` agar enkapsulasi terjaga.
2. **Ada baris kosong sebelum `<?php`** pada `config.php`, `Database.php`, `auth.php`, dan `Form.php`. Spasi itu ikut terkirim sebelum JSON dan dapat memicu error *headers already sent*. Solusi: hapus baris kosong di awal file.
3. **DELETE mengembalikan 400** karena endpoint mewajibkan body JSON, padahal DELETE tidak mengirim body. Solusi: body JSON hanya diwajibkan untuk POST/PUT/PATCH.
4. **Prefix URL** pada modul memakai `/Lab10Web`, sedangkan folder project ini `lab10_php_oop`. Solusi: URL disesuaikan menjadi `/lab10_php_oop` dan dibaca dari atribut `data-api-url`.
5. Langkah debugging: buka endpoint langsung di browser untuk memastikan JSON murni, periksa DevTools → Network (status, payload, response), Console untuk error JavaScript, dan phpMyAdmin untuk memastikan data tersimpan.

### Jawaban Pertanyaan Pemahaman
1. **API** adalah antarmuka komunikasi antarperangkat lunak; **REST API** adalah API yang dirancang dengan gaya REST: berbasis resource (URL) dan memakai method HTTP standar.
2. **Endpoint** adalah alamat resource yang menerima request, mis. `GET /api/artikel.php`.
3. **GET** membaca data, **POST** membuat data, **PUT** mengganti seluruh resource, **PATCH** mengubah sebagian resource, **DELETE** menghapus data.
4. JSON ringan, mudah dibaca manusia, tidak bergantung bahasa, dan dapat langsung diolah JavaScript.
5. Body JSON mengirim data terstruktur (objek/array bersarang, tipe data jelas) dengan `Content-Type: application/json` dan dibaca lewat `php://input`; form-urlencoded berbentuk `key=value&key2=value2`, dibaca lewat `$_POST`.
6. Karena `fetch` tidak melempar error untuk status 4xx/5xx; `response.ok` memastikan permintaan benar-benar berhasil sebelum data diproses.
7. `JSON.stringify()` mengubah objek JavaScript menjadi string JSON untuk dikirim; `response.json()` membaca body response dan mengubahnya menjadi objek JavaScript.
8. Karena validasi di JavaScript mudah dilewati (DevTools, Postman, curl); server harus memastikan data aman dan benar.
9. Karena browser otomatis mengirim cookie session, sehingga situs lain dapat memaksa browser pengguna yang sedang login mengirim request tanpa sepengetahuannya. Token CSRF mencegah hal ini.
10. **401** belum terautentikasi (belum login), **403** sudah dikenali tetapi tidak berhak/token tidak valid, **404** resource tidak ditemukan, **500** kesalahan di sisi server.
