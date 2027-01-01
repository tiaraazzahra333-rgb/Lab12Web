
# PRAKTIKUM 12 – INTEGRASI API DAN WEB DINAMIS
## REST API, JSON, HTTP Method, Fetch API, dan AJAX

### IDENTITAS MAHASISWA

| Keterangan | Data |
|---|---|
| Nama | Tiara Az Zahra |
| NIM | 312510070 |
| Program Studi | Teknik Informatika |
| Mata Kuliah | Pemrograman Web |
| Praktikum | 12 |
| Project | Aplikasi Modular PHP |

---

# 1. PENDAHULUAN

Pada Praktikum 12 ini, saya melanjutkan pengembangan aplikasi modular PHP yang sudah dibuat pada Praktikum 10 dan Praktikum 11. Pengembangan dilakukan dengan menambahkan fitur integrasi REST API, penggunaan JSON, serta Fetch API untuk menghubungkan halaman website dengan server.

Pada praktikum sebelumnya, aplikasi sudah memiliki fitur pengelolaan artikel, kategori, login, registrasi, dan autentikasi pengguna. Pada praktikum kali ini, aplikasi dikembangkan agar proses pengambilan dan pengiriman data dapat dilakukan secara asynchronous menggunakan JavaScript Fetch API.

Dengan adanya fitur tersebut, data artikel dapat diambil dari server dan ditampilkan pada halaman website tanpa harus memuat ulang seluruh halaman. Selain itu, pengguna yang sudah login dapat menambahkan artikel melalui formulir yang tersedia.

Project ini menggunakan PHP sebagai bahasa pemrograman backend, MySQL/MariaDB sebagai database, JavaScript untuk proses Fetch API, serta Apache sebagai web server melalui XAMPP.

# 2. TUJUAN PRAKTIKUM

Tujuan dari pengerjaan Praktikum 12 ini adalah:

1. Memahami konsep API dan REST API dalam pengembangan aplikasi web.
2. Memahami penggunaan JSON sebagai format pertukaran data antara client dan server.
3. Memahami fungsi HTTP method GET dan POST.
4. Membuat endpoint API menggunakan PHP.
5. Mengambil data artikel dari server menggunakan Fetch API.
6. Mengirim data artikel ke server tanpa memuat ulang halaman.
7. Menerapkan validasi data pada proses pengiriman artikel.
8. Menerapkan autentikasi agar proses penambahan artikel hanya dapat dilakukan oleh pengguna yang sudah login.
9. Memeriksa request dan response melalui fitur Network pada Developer Tools browser.
10. Memastikan data yang dikirim melalui API dapat tersimpan pada database.

# 3. TEKNOLOGI DAN PERANGKAT YANG DIGUNAKAN

| No. | Teknologi/Perangkat | Kegunaan |
|---|---|---|
| 1 | PHP | Mengelola proses backend dan endpoint API. |
| 2 | MySQL/MariaDB | Menyimpan data artikel dan kategori. |
| 3 | XAMPP | Menjalankan Apache dan MySQL secara lokal. |
| 4 | Apache | Web server untuk menjalankan aplikasi. |
| 5 | JavaScript | Mengatur interaksi halaman dan proses Fetch API. |
| 6 | Fetch API | Mengambil dan mengirim data ke server. |
| 7 | JSON | Format pertukaran data antara browser dan server. |
| 8 | HTML | Membuat struktur halaman dan formulir artikel. |
| 9 | CSS | Mengatur tampilan aplikasi. |
| 10 | Visual Studio Code | Editor untuk mengembangkan project. |
| 11 | Google Chrome | Menjalankan aplikasi dan memeriksa request melalui Developer Tools. |

# 4. STRUKTUR PROJECT

Project Praktikum 12 masih menggunakan struktur aplikasi modular dari praktikum sebelumnya. Beberapa bagian ditambahkan untuk mendukung penggunaan REST API dan Fetch API.

Struktur utama project:

```text
lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   ├── css/
│   ├── js/
│   │   └── artikel-api.js
│   └── img/
│
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── artikel/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   ├── hapus.php
│   │   └── api-demo.php
│   │
│   ├── kategori/
│   └── auth/
│
├── template/
│
├── index.php
├── functions.php
├── .htaccess
└── README.md
```

Keterangan beberapa file yang berhubungan dengan Praktikum 12:

- `api/artikel.php` merupakan endpoint yang digunakan untuk menerima request dan mengirimkan respons dalam format JSON.
- `assets/js/artikel-api.js` berisi kode JavaScript untuk mengambil dan mengirim data menggunakan Fetch API.
- `module/artikel/api-demo.php` merupakan halaman yang menyediakan formulir penambahan artikel dan menampilkan daftar artikel dari API.
- `class/Database.php` digunakan untuk mengatur koneksi aplikasi dengan database.
- `class/Auth.php` digunakan untuk mengatur autentikasi pengguna.
- `index.php` digunakan untuk mengatur routing halaman aplikasi.

# 5. IMPLEMENTASI REST API

REST API digunakan sebagai penghubung antara halaman website dengan server. Pada project ini, endpoint artikel dibuat melalui file `api/artikel.php`.

Alamat endpoint:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Endpoint ini digunakan untuk mengambil data artikel dan menerima pengiriman artikel dari halaman demo.

## 5.1 HTTP Method GET

Method GET digunakan untuk mengambil data artikel dari database. Ketika halaman Demo REST API dibuka atau tombol Muat Ulang ditekan, JavaScript akan mengirimkan request GET ke endpoint artikel.

Server kemudian mengambil data artikel dari database dan mengembalikannya dalam bentuk JSON.

Contoh bentuk respons JSON:

```json
{
    "success": true,
    "data": [
        {
            "id": 2,
            "judul": "Mengenal Teknologi di Era Digital"
        }
    ]
}
```

Data yang dikembalikan oleh server kemudian diproses oleh JavaScript dan ditampilkan pada bagian Daftar Artikel.

## 5.2 HTTP Method POST

Method POST digunakan untuk menambahkan artikel baru ke dalam database.

Prosesnya dimulai ketika pengguna mengisi formulir artikel dan menekan tombol Simpan Artikel. Data yang sudah diisi kemudian dikirimkan ke endpoint API menggunakan Fetch API.

Data dikirim dalam format JSON sehingga server dapat membaca isi request dan melakukan validasi sebelum menyimpan data ke database.

Apabila proses berhasil, server memberikan respons dengan status HTTP 201 Created.

## 5.3 Format JSON

JSON merupakan format data yang digunakan untuk pertukaran informasi antara browser dan server.

Pada project ini, JSON digunakan ketika browser meminta daftar artikel dan ketika browser mengirimkan data artikel baru.

Penggunaan JSON mempermudah proses pengolahan data karena strukturnya sederhana dan dapat dibaca oleh JavaScript maupun PHP.

# 6. IMPLEMENTASI FETCH API

Fetch API digunakan untuk melakukan komunikasi antara halaman website dengan endpoint API tanpa harus melakukan pemuatan ulang seluruh halaman.

File JavaScript yang digunakan adalah:

```text
assets/js/artikel-api.js
```

Pada halaman Demo REST API, Fetch API digunakan untuk dua proses utama, yaitu mengambil daftar artikel dan mengirimkan data artikel baru.

## 6.1 Mengambil Data Artikel

Ketika halaman demo dibuka, JavaScript menjalankan proses pengambilan data artikel dari endpoint.

Data yang diterima kemudian diubah menjadi objek JavaScript melalui proses pembacaan respons JSON.

Jika data berhasil diterima, daftar artikel akan ditampilkan pada halaman. Jika belum terdapat artikel, halaman menampilkan informasi bahwa belum ada artikel.

## 6.2 Mengirim Data Artikel

Pengiriman data dilakukan melalui formulir Tambah Artikel.

Data yang dikirim meliputi:

- Judul artikel.
- Kategori.
- Status artikel.
- Tag.
- Tanggal.
- Isi artikel.

Setelah tombol Simpan Artikel ditekan, data dikirim menggunakan method POST.

Jika server menerima dan menyimpan data dengan benar, halaman menampilkan pesan bahwa artikel berhasil ditambahkan. Daftar artikel kemudian diperbarui kembali agar data terbaru dapat langsung terlihat.

# 7. FITUR YANG BERHASIL DITERAPKAN

| No. | Fitur | Keterangan |
|---|---|---|
| 1 | Demo REST API | Halaman khusus untuk mencoba integrasi API. |
| 2 | GET Artikel | Mengambil daftar artikel dari server. |
| 3 | POST Artikel | Menambahkan artikel melalui Fetch API. |
| 4 | JSON Response | Server mengirimkan data dalam format JSON. |
| 5 | Fetch API | Menghubungkan frontend dengan endpoint backend. |
| 6 | Muat Ulang | Mengambil kembali daftar artikel dari server. |
| 7 | Validasi Form | Memeriksa kolom wajib sebelum pengiriman. |
| 8 | Autentikasi | Membatasi penambahan artikel untuk pengguna yang belum login. |
| 9 | Network Testing | Memeriksa request dan response melalui Developer Tools. |

# 8. CARA MENJALANKAN PROJECT

Berikut langkah-langkah untuk menjalankan aplikasi pada komputer lokal:

1. Pastikan XAMPP sudah terpasang.
2. Jalankan XAMPP Control Panel.
3. Aktifkan Apache dan MySQL.
4. Pastikan folder project berada di dalam direktori:

```text
C:\xampp3\htdocs\lab10_php_oop
```

5. Pastikan database aplikasi sudah tersedia dan konfigurasi koneksi database sesuai dengan pengaturan lokal.
6. Buka browser Google Chrome.
7. Masukkan alamat berikut:

```text
http://localhost/lab10_php_oop/
```

8. Halaman utama aplikasi akan terbuka.
9. Pilih menu Demo REST API untuk mencoba fitur integrasi API.

Alamat halaman demo:

```text
http://localhost/lab10_php_oop/artikel/api-demo
```

Alamat endpoint API:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

# 9. PENGUJIAN APLIKASI

Pengujian dilakukan untuk memastikan fitur yang sudah dibuat dapat berjalan sesuai dengan tujuan praktikum.

Pengujian dilakukan melalui halaman aplikasi dan Developer Tools pada browser, khususnya bagian Network dengan filter Fetch/XHR.

## 9.1 Pengujian Halaman Demo REST API

Halaman Demo REST API berhasil dibuka dan menampilkan formulir untuk menambahkan artikel serta bagian daftar artikel.

**Bukti screenshot:**

`01-halaman-demo-api.webp`

## 9.2 Pengujian Penambahan Artikel

Pengujian dilakukan dengan mengisi formulir artikel, kemudian menekan tombol Simpan Artikel.

Data artikel berhasil dikirim dan disimpan. Aplikasi menampilkan pesan bahwa artikel berhasil ditambahkan.

**Bukti screenshot:**

`02-post-artikel-berhasil.webp`

## 9.3 Pengujian GET Menggunakan Fetch API

Pengujian dilakukan dengan menekan tombol Muat Ulang pada halaman Demo REST API.

Data artikel berhasil dimuat kembali dari server tanpa harus memuat ulang seluruh halaman.

**Bukti screenshot:**

`03-get-artikel-berhasil.webp`

## 9.4 Pengujian Endpoint JSON

Endpoint API dibuka secara langsung melalui browser untuk memastikan server mengirimkan respons dalam format JSON.

Hasil pengujian menunjukkan bahwa endpoint berhasil mengembalikan data artikel dengan nilai `success` bernilai `true`.

**Bukti screenshot:**

`04-endpoint-json.webp`

## 9.5 Pengujian Request GET pada Network

Pengujian dilakukan melalui Developer Tools dengan membuka tab Network dan memilih filter Fetch/XHR.

Pada hasil pengujian terlihat request menuju `artikel.php` menggunakan Fetch API.

**Bukti screenshot:**

`05-network-fetch-get.webp`

## 9.6 Pemeriksaan Headers GET

Pada bagian Headers, terlihat informasi request yang dikirimkan oleh browser.

Hasil pengujian menunjukkan:

| Komponen | Hasil |
|---|---|
| Request URL | `/lab10_php_oop/api/artikel.php` |
| Request Method | GET |
| Status Code | 200 OK |
| Content-Type | application/json |

Status 200 menunjukkan bahwa server berhasil memproses permintaan pengambilan data.

**Bukti screenshot:**

`06-get-headers-200.webp`

## 9.7 Pengujian Request POST pada Network

Setelah formulir artikel dikirim, request POST muncul pada bagian Network.

Hasil pengujian menunjukkan bahwa proses pengiriman data berhasil dilakukan melalui Fetch API.

**Bukti screenshot:**

`07-network-post-201.webp`

## 9.8 Pemeriksaan Headers POST

Pada bagian Headers terlihat bahwa browser mengirimkan data menggunakan method POST.

Hasil pengujian:

| Komponen | Hasil |
|---|---|
| Request URL | `/lab10_php_oop/api/artikel.php` |
| Request Method | POST |
| Status Code | 201 Created |
| Content-Type | application/json |

Status 201 Created menunjukkan bahwa artikel berhasil dibuat oleh server.

**Bukti screenshot:**

`08-post-headers-201.webp`

## 9.9 Pengujian POST Tanpa Login

Pengujian dilakukan dengan keluar dari akun terlebih dahulu, kemudian mencoba mengirim artikel melalui formulir Demo REST API.

Hasil pengujian menunjukkan bahwa server menolak permintaan karena pengguna belum login.

Respons yang ditampilkan:

```text
Silakan login terlebih dahulu.
```

Pada Network terlihat status HTTP 401 Unauthorized.

Pengujian ini menunjukkan bahwa endpoint penambahan artikel sudah menerapkan pembatasan akses berdasarkan status login pengguna.

**Bukti screenshot:**

`09-post-tanpa-login-401.webp`

## 9.10 Pengujian Validasi Form

Pengujian dilakukan dengan mencoba mengirim formulir ketika kolom judul artikel dikosongkan.

Browser menampilkan pesan:

```text
Please fill out this field.
```

Pesan tersebut muncul karena kolom judul memiliki aturan wajib diisi pada formulir HTML.

Dengan demikian, browser mencegah formulir dikirim ketika data wajib belum dilengkapi.

Pengujian ini merupakan bukti validasi pada sisi browser. Pengujian ini belum membuktikan respons validasi server dengan status 400 Bad Request.

**Bukti screenshot:**

`10-validasi-html-browser.webp`

# 10. HASIL PENGUJIAN

Berdasarkan pengujian yang telah dilakukan, berikut rangkuman hasilnya:

| No. | Skenario Pengujian | Hasil | Status |
|---|---|---|---|
| 1 | Membuka halaman Demo REST API | Halaman berhasil dibuka | Berhasil |
| 2 | Mengambil data artikel dengan GET | Data berhasil ditampilkan | Berhasil |
| 3 | Membuka endpoint JSON | Respons JSON berhasil ditampilkan | Berhasil |
| 4 | Menambahkan artikel dengan POST | Artikel berhasil disimpan | Berhasil |
| 5 | Memeriksa request GET | Status 200 OK | Berhasil |
| 6 | Memeriksa request POST | Status 201 Created | Berhasil |
| 7 | POST tanpa login | Server menolak dengan status 401 | Berhasil |
| 8 | Mengosongkan judul artikel | Browser menolak pengiriman formulir | Berhasil pada validasi HTML |
| 9 | Validasi server dengan status 400 | Belum diuji | Belum dibuktikan |
| 10 | Pemeriksaan data melalui phpMyAdmin | Belum dilampirkan | Belum dibuktikan |

# 11. KENDALA DAN CARA MENGATASINYA

Selama pengerjaan Praktikum 12, terdapat beberapa kendala yang ditemui.

### 11.1 Halaman Demo REST API Tidak Langsung Terbuka

Pada awal pengujian, halaman Demo REST API sempat mengalami kendala ketika diakses melalui browser.

Pengecekan dilakukan pada alamat project dan konfigurasi routing. Setelah penyesuaian dilakukan, halaman demo dapat dibuka kembali.

### 11.2 Pengujian Harus Login Terlebih Dahulu

Ketika mencoba menambahkan artikel, aplikasi meminta pengguna untuk login terlebih dahulu.

Hal tersebut terjadi karena endpoint POST memiliki pembatasan akses. Setelah login menggunakan akun yang sudah terdaftar, proses penambahan artikel dapat dilakukan.

### 11.3 Menemukan Tab Network pada Developer Tools

Pada awalnya, tab Network belum ditemukan karena tombol F12 pada laptop membuka aplikasi lain.

Untuk mengatasinya, Developer Tools dibuka menggunakan kombinasi tombol:

```text
Ctrl + Shift + I
```

Setelah Developer Tools terbuka, tab Network dipilih dan filter Fetch/XHR digunakan untuk melihat request API.

### 11.4 Validasi Form Ketika Kolom Kosong

Ketika kolom judul dikosongkan, browser langsung menampilkan pesan bahwa kolom tersebut wajib diisi.

Hal ini menunjukkan bahwa validasi HTML sudah berjalan sebelum request dikirim ke server. Oleh karena itu, hasil tersebut tidak dapat digunakan sebagai bukti respons HTTP 400 dari endpoint API.

# 12. KESIMPULAN

Berdasarkan pengerjaan Praktikum 12, dapat disimpulkan bahwa aplikasi modular PHP yang sudah dibuat pada praktikum sebelumnya berhasil dikembangkan dengan menambahkan integrasi REST API dan Fetch API.

Endpoint artikel dapat digunakan untuk mengambil data menggunakan method GET dan menambahkan data menggunakan method POST. Data yang dikirim dan diterima menggunakan format JSON sehingga proses komunikasi antara browser dan server menjadi lebih terstruktur.

Pengujian melalui Network pada Developer Tools juga menunjukkan bahwa request GET berhasil dengan status 200 OK, sedangkan request POST berhasil dengan status 201 Created.

Selain itu, pengujian tanpa login menunjukkan bahwa server dapat menolak permintaan POST dengan status 401 Unauthorized. Validasi formulir pada sisi browser juga berjalan ketika kolom wajib tidak diisi.

Melalui praktikum ini, saya menjadi lebih memahami bagaimana frontend dan backend saling berkomunikasi menggunakan API, bagaimana data dikirim dalam format JSON, serta bagaimana memeriksa request dan response menggunakan Developer Tools.

# 13. PENUTUP

Demikian dokumentasi Praktikum 12 mengenai Integrasi API dan Web Dinamis menggunakan REST API, JSON, HTTP Method, dan Fetch API.

Project ini merupakan pengembangan dari aplikasi modular PHP yang sudah dibuat pada Praktikum 10 dan Praktikum 11. Dengan penambahan fitur API, aplikasi dapat melakukan pertukaran data antara browser dan server secara asynchronous.

Dokumentasi ini disusun berdasarkan proses pengerjaan dan pengujian yang telah dilakukan pada aplikasi.

---

**Nama:** Tiara Az Zahra  
**NIM:** 312510070  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web  
**Praktikum:** 12
