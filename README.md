# Praktikum 12 – Integrasi API dan Web Dinamis

**Pengembangan lanjutan project Praktikum 10 dan 11 menggunakan REST API, JSON, Fetch API, dan AJAX.**

## Identitas Mahasiswa

| Keterangan | Data |
|---|---|
| Nama | Tiara Az Zahra |
| NIM | 312510070 |
| Program Studi | Teknik Informatika |
| Universitas | Universitas Pelita Bangsa |
| Mata Kuliah | Pemrograman Web |
| Praktikum | 12 |

---

## 1. Pendahuluan

Praktikum 12 ini merupakan kelanjutan dari aplikasi modular PHP yang sudah dibuat pada Praktikum 10 dan Praktikum 11. Pada praktikum sebelumnya, aplikasi sudah memiliki pengelolaan artikel dan kategori, koneksi database melalui class `Database`, routing menggunakan `index.php`, serta fitur registrasi, login, logout, session, dan pembatasan hak akses.

Pada pengembangan kali ini, aplikasi ditambahkan fitur REST API untuk mengelola data artikel. Browser dapat meminta data dari server dalam format JSON melalui Fetch API. Data artikel juga dapat ditambahkan, diperbarui, dan dihapus tanpa harus memuat ulang seluruh halaman.

Project lama tetap dipertahankan. Perubahan utama berada pada folder `api/`, file JavaScript di `assets/js/`, dan halaman demo pada `module/artikel/`.

## 2. Tujuan Praktikum

1. Memahami penggunaan API, REST API, endpoint, request, response, dan JSON.
2. Menerapkan HTTP method GET, POST, PUT, PATCH, dan DELETE.
3. Membuat endpoint API yang menghasilkan respons JSON.
4. Mengambil dan menampilkan data artikel menggunakan Fetch API.
5. Mengirim data dari browser ke server tanpa reload halaman.
6. Menerapkan validasi input di sisi server.
7. Menggunakan prepared statement melalui class Database.
8. Membatasi operasi perubahan data berdasarkan session login.
9. Menerapkan token CSRF pada request yang mengubah data.
10. Memeriksa respons dan menangani kondisi loading, data kosong, serta kesalahan.

## 3. Teknologi dan Perangkat

| Teknologi | Kegunaan |
|---|---|
| PHP | Menangani logika aplikasi dan endpoint API |
| MySQL/MariaDB | Menyimpan data pengguna, kategori, dan artikel |
| Apache | Menjalankan aplikasi web secara lokal |
| XAMPP | Lingkungan server lokal |
| HTML | Membentuk halaman demo API |
| CSS | Mengatur tampilan halaman |
| JavaScript | Mengelola event dan Fetch API |
| JSON | Format pertukaran data antara browser dan server |
| Visual Studio Code | Editor kode program |
| phpMyAdmin | Mengelola dan memeriksa database |
| Browser DevTools | Memeriksa Network dan Console |

## 4. Struktur Project

Project ini tetap menggunakan struktur dari Praktikum 10 dan 11. Beberapa file baru ditambahkan untuk kebutuhan Praktikum 12.

```text
lab10_php_oop/
├── api/
│   └── artikel.php                 # Endpoint REST API artikel
├── assets/
│   ├── js/
│   │   └── artikel-api.js          # Fetch GET, POST, PUT, DELETE
│   └── style.css                   # Tampilan aplikasi dan halaman API
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── admin/
│   ├── artikel/
│   │   ├── api-demo.php            # Halaman demo Fetch API
│   │   ├── form.php
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   ├── dashboard/
│   ├── kategori/
│   └── profil/
├── template/
│   ├── footer.php
│   ├── header.php
│   └── sidebar.php
├── .htaccess
├── config.php
├── database.sql
├── database_p11.sql
├── functions.php
├── index.php
└── README.md
```

Folder dan file Praktikum 10–11 tetap disertakan agar fitur sebelumnya tidak terpisah dari pengembangan Praktikum 12.

## 5. Persiapan dan Konfigurasi

### 5.1 Menyiapkan server lokal

1. Ekstrak folder project.
2. Salin folder `lab10_php_oop` ke direktori `htdocs` XAMPP.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Import file `database.sql`.
6. Pastikan database `latihan_oop` berhasil dibuat.

File `database.sql` berisi tabel `users`, `kategori`, dan `artikel`. Tabel artikel memiliki kolom `id`, `judul`, `kategori_id`, `status`, `tag`, `isi`, dan `tanggal`. Tabel kategori juga sudah memiliki dua data awal, yaitu Teknologi dan Pendidikan.

### 5.2 Konfigurasi database

Buka `config.php` dan sesuaikan pengaturan dengan MySQL di komputer masing-masing.

```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

Konfigurasi di atas menggunakan pengaturan default XAMPP. Jika MySQL menggunakan password atau nama database yang berbeda, sesuaikan nilainya.

### 5.3 Membuka aplikasi

Jika folder project berada di `htdocs/lab10_php_oop`, alamat aplikasinya:

```text
http://localhost/lab10_php_oop/
```

Halaman demo API dapat dibuka melalui menu **Demo REST API** atau alamat:

```text
http://localhost/lab10_php_oop/artikel/api-demo
```

Endpoint API:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Prefix URL mengikuti nama folder project karena aplikasi menghitung `BASE` secara otomatis. Jika folder diganti, pastikan nilai `RewriteBase` pada `.htaccess` juga disesuaikan.

## 6. Implementasi REST API

Endpoint dibuat pada `api/artikel.php`. File ini berdiri sendiri dan tidak memuat template HTML sehingga hasil responsnya berupa JSON murni.

Header respons menggunakan:

```http
Content-Type: application/json; charset=utf-8
```

### 6.1 Daftar endpoint dan HTTP method

| Method | URL | Fungsi | Akses |
|---|---|---|---|
| GET | `/api/artikel.php` | Mengambil seluruh artikel | Publik |
| GET | `/api/artikel.php?id=1` | Mengambil artikel berdasarkan ID | Publik |
| POST | `/api/artikel.php` | Menambahkan artikel | Harus login + CSRF |
| PUT | `/api/artikel.php?id=1` | Memperbarui seluruh data artikel | Harus login + CSRF |
| PATCH | `/api/artikel.php?id=1` | Memperbarui sebagian data artikel | Harus login + CSRF |
| DELETE | `/api/artikel.php?id=1` | Menghapus artikel | Harus login + CSRF |

### 6.2 GET – mengambil daftar artikel

Request:

```http
GET /lab10_php_oop/api/artikel.php
```

Contoh respons berhasil:

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "judul": "Contoh Artikel",
      "kategori_id": 1,
      "kategori": "Teknologi",
      "status": "draft",
      "tag": "php, web",
      "isi": "Isi artikel contoh.",
      "tanggal": "2026-12-30"
    }
  ]
}
```

Apabila belum ada data, properti `data` tetap dikirim sebagai array kosong:

```json
{
  "success": true,
  "data": []
}
```

### 6.3 POST – menambahkan artikel

POST menerima data dalam bentuk JSON. Pengguna harus login terlebih dahulu. Request juga harus menyertakan token CSRF pada header `X-CSRF-Token`.

Contoh request body:

```json
{
  "judul": "Belajar REST API dengan PHP",
  "kategori_id": 1,
  "status": "draft",
  "tag": "PHP, REST API",
  "isi": "Artikel ini membahas dasar penggunaan REST API.",
  "tanggal": "2026-12-30"
}
```

Contoh header:

```http
Content-Type: application/json
X-CSRF-Token: token-session-dari-halaman
```

Jika data berhasil disimpan, server mengembalikan status `201 Created`.

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan.",
  "id": 3
}
```

Nilai ID pada contoh hanya ilustrasi. ID sebenarnya diberikan oleh database.

### 6.4 PUT – memperbarui seluruh data

PUT digunakan ketika seluruh kolom artikel ingin dikirim kembali untuk diperbarui.

```http
PUT /lab10_php_oop/api/artikel.php?id=1
```

Request body menggunakan struktur data artikel lengkap seperti contoh POST. Server memeriksa ID, memeriksa kategori, dan memvalidasi seluruh kolom sebelum menjalankan query update.

### 6.5 PATCH – memperbarui sebagian data

PATCH digunakan jika hanya beberapa kolom yang ingin diubah.

```http
PATCH /lab10_php_oop/api/artikel.php?id=1
```

Contoh request body:

```json
{
  "judul": "Judul Artikel yang Diperbarui",
  "status": "terbit"
}
```

Kolom lain tidak perlu dikirim dan tidak ikut diubah.

### 6.6 DELETE – menghapus artikel

```http
DELETE /lab10_php_oop/api/artikel.php?id=1
```

Penghapusan hanya dapat dilakukan oleh pengguna yang sudah login dan mengirim token CSRF yang sesuai.

Contoh respons:

```json
{
  "success": true,
  "message": "Artikel berhasil dihapus.",
  "id": 1
}
```

## 7. Implementasi Fetch API

JavaScript berada pada `assets/js/artikel-api.js`. File ini menangani komunikasi browser dengan endpoint API.

Fitur yang diterapkan:

- **GET:** mengambil daftar artikel dan menampilkan hasilnya.
- **POST:** menyimpan artikel baru tanpa reload.
- **PUT:** memperbarui artikel yang dipilih melalui formulir.
- **DELETE:** menghapus artikel setelah pengguna memberikan konfirmasi.
- **Loading state:** menampilkan informasi saat data sedang dimuat atau dikirim.
- **Empty state:** memberikan informasi jika belum ada artikel.
- **Error handling:** menampilkan pesan jika request gagal atau respons server tidak sesuai.
- **Keamanan tampilan:** data artikel dimasukkan menggunakan `textContent`, bukan dirender sebagai HTML dari input pengguna.

Pada halaman `module/artikel/api-demo.php`, formulir disediakan untuk memasukkan judul, kategori, status, tag, tanggal, dan isi artikel. Tombol Edit akan mengisi kembali formulir, sedangkan tombol Hapus meminta konfirmasi sebelum mengirim request DELETE.

## 8. Validasi dan Keamanan

Beberapa pemeriksaan diterapkan pada endpoint agar data yang masuk tidak langsung disimpan tanpa diperiksa.

1. **Validasi server:** judul, kategori, status, isi, dan tanggal diperiksa kembali di PHP.
2. **Prepared statement:** query database dijalankan melalui method pada class `Database` yang menggunakan parameter.
3. **Autentikasi:** POST, PUT, PATCH, dan DELETE hanya dapat digunakan oleh pengguna yang sudah login.
4. **CSRF:** request perubahan data harus membawa token session yang cocok.
5. **Validasi ID:** ID artikel harus berupa bilangan bulat positif.
6. **Validasi kategori:** kategori yang dikirim harus tersedia di database.
7. **Pembatasan method:** endpoint hanya menerima GET, POST, PUT, PATCH, dan DELETE.
8. **Pesan error umum:** detail exception tidak dikirim ke browser, sedangkan detail teknis dicatat melalui `error_log`.
9. **Pencegahan HTML injection pada tampilan:** judul dan isi artikel ditampilkan sebagai teks biasa menggunakan `textContent`.
10. **Session cookie:** pengaturan `httponly` dan `samesite` tetap digunakan seperti pada project sebelumnya.

Token CSRF dibuat oleh fungsi `token()` dari `functions.php`, lalu diberikan ke halaman demo sebagai data atribut. JavaScript mengirim token tersebut pada setiap request yang mengubah data.

## 9. Pengujian

Pengujian dilakukan melalui browser, halaman demo, DevTools, dan phpMyAdmin. Tabel berikut merupakan daftar skenario yang perlu diperiksa saat aplikasi dijalankan di komputer lokal.

| No. | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | GET daftar artikel | HTTP 200 dan JSON berisi data artikel |
| 2 | GET ketika tabel kosong | HTTP 200 dan `data` berupa array kosong |
| 3 | GET dengan ID yang tidak ditemukan | HTTP 404 |
| 4 | POST tanpa judul atau isi | HTTP 400 dan pesan validasi |
| 5 | POST dengan JSON tidak valid | HTTP 400 |
| 6 | POST tanpa login | HTTP 401 |
| 7 | POST tanpa token CSRF yang benar | HTTP 403 |
| 8 | POST dengan data valid setelah login | HTTP 201 dan data tersimpan |
| 9 | PUT dengan ID yang tidak ditemukan | HTTP 404 |
| 10 | PATCH dengan data sebagian yang valid | HTTP 200 |
| 11 | DELETE dengan ID yang tidak ditemukan | HTTP 404 |
| 12 | Request menggunakan method yang tidak didukung | HTTP 405 |
| 13 | Fetch gagal atau server tidak dapat dihubungi | Pesan kesalahan ditampilkan pada halaman |
| 14 | Artikel berisi karakter HTML | Karakter ditampilkan sebagai teks, tidak dieksekusi |

### 9.1 Memeriksa Network

1. Buka halaman Demo REST API.
2. Tekan `F12` atau klik kanan lalu pilih Inspect.
3. Buka tab **Network**.
4. Pilih filter **Fetch/XHR**.
5. Tambahkan atau ubah artikel melalui formulir.
6. Pilih request `artikel.php`.
7. Periksa Request Method, Status Code, Request Payload, dan Response.

### 9.2 Memeriksa Console

Tab Console dapat digunakan untuk melihat kesalahan JavaScript. Jika request gagal, periksa juga pesan yang ditampilkan pada halaman demo.

### 9.3 Memeriksa database

Buka phpMyAdmin, pilih database `latihan_oop`, kemudian buka tabel `artikel`. Periksa apakah data yang ditambahkan atau diubah melalui halaman demo sudah sesuai dengan data yang tersimpan.

**Catatan bukti pengujian:** hasil aktual perlu diambil dari aplikasi yang dijalankan pada komputer masing-masing. Screenshot pengujian Praktikum 12 tidak dibuat seolah-olah sudah dilakukan. Simpan screenshot GET JSON, Network GET/POST, hasil penyimpanan database, penolakan tanpa login, dan validasi input pada folder `screenshot/` setelah pengujian selesai.

## 10. Kendala yang Mungkin Ditemui dan Cara Memeriksanya

| Kendala | Hal yang perlu diperiksa |
|---|---|
| Koneksi database gagal | Pastikan MySQL aktif dan konfigurasi `config.php` sesuai |
| Halaman menampilkan 404 | Periksa `mod_rewrite`, `.htaccess`, dan `RewriteBase` |
| Endpoint menghasilkan HTTP 500 | Periksa log PHP/Apache dan pastikan tabel database tersedia |
| POST mendapat HTTP 401 | Login terlebih dahulu sebelum menambah artikel |
| POST/PUT/PATCH/DELETE mendapat HTTP 403 | Muat ulang halaman agar token CSRF terbaru digunakan |
| Daftar artikel kosong | Periksa isi tabel artikel dan kategori di phpMyAdmin |
| Kategori tidak tersedia | Pastikan tabel kategori berisi kategori yang dipilih |
| JavaScript tidak berjalan | Periksa pemanggilan `artikel-api.js` dan tab Console |
| Respons tidak dapat dibaca sebagai JSON | Pastikan endpoint tidak mengeluarkan warning PHP atau HTML sebelum JSON |

## 11. Bagian Project yang Dipertahankan

Pengembangan Praktikum 12 tidak menghapus fitur utama dari praktikum sebelumnya, yaitu:

- Class `Database` untuk koneksi dan query database.
- Class `Form` untuk kebutuhan form pada aplikasi.
- Class `Auth` untuk pemeriksaan login dan role.
- Routing modular melalui `index.php`.
- Template header, sidebar, dan footer.
- Modul artikel dan kategori.
- Registrasi, login, logout, dashboard, dan profil.
- Pembatasan akses halaman berdasarkan session.

Dengan demikian, halaman demo API menjadi tambahan pada aplikasi yang sudah ada, bukan aplikasi terpisah.

## 12. Kesimpulan

Melalui Praktikum 12, aplikasi yang sebelumnya sudah memiliki fitur CRUD dan autentikasi dikembangkan lagi dengan menambahkan REST API. Data artikel sekarang dapat diambil dalam bentuk JSON dan ditampilkan menggunakan Fetch API. Pengguna yang sudah login juga dapat menambahkan, memperbarui, dan menghapus artikel tanpa perlu memuat ulang seluruh halaman.

Dari pengerjaan ini, saya memahami bahwa komunikasi antara frontend dan backend dapat dilakukan melalui endpoint API dengan HTTP method yang sesuai. Saya juga memahami pentingnya validasi di server, prepared statement, session, dan token CSRF agar proses pertukaran data tidak hanya berjalan, tetapi juga memiliki pemeriksaan keamanan dasar.

## 13. Referensi

1. Modul Praktikum Pemrograman Web – Praktikum 10: PHP OOP dan Framework Modular.
2. Modul Praktikum Pemrograman Web – Praktikum 11: Autentikasi dan Manajemen Sesi PHP.
3. Modul Praktikum Pemrograman Web – Praktikum 12: Integrasi API dan Web Dinamis.
4. MDN Web Docs – [Using the Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch).
5. MDN Web Docs – [HTTP request methods](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Methods).
6. PHP Manual – [json_encode()](https://www.php.net/manual/en/function.json-encode.php).
7. PHP Manual – [json_decode()](https://www.php.net/manual/en/function.json-decode.php).
8. PHP Manual – [MySQLi prepared statements](https://www.php.net/manual/en/mysqli.quickstart.prepared-statements.php).
9. Fielding, R. T. (2000). *Architectural Styles and the Design of Network-based Software Architectures*.

---

**Akhir Praktikum 12 – Integrasi API dan Web Dinamis**
