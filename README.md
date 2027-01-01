
# PRAKTIKUM 12
# INTEGRASI API REST, JSON, FETCH API, DAN AJAX

**Mata Kuliah:** Pemrograman Web  
**Nama:** Tiara Az Zahra  
**NIM:** 312510070  
**Program Studi:** Teknik Informatika  
**Universitas:** Universitas Pelita Bangsa  

---

## 1. Pendahuluan

Pada Praktikum 12 ini, saya melanjutkan pengembangan aplikasi web dari praktikum sebelumnya dengan menambahkan integrasi API REST, JSON, Fetch API, dan AJAX.

Pada praktikum ini saya mempelajari bagaimana halaman web dapat berkomunikasi dengan server untuk mengambil dan mengirim data tanpa harus memuat ulang seluruh halaman. Komunikasi tersebut dilakukan menggunakan Fetch API, sedangkan data yang dikirim dan diterima menggunakan format JSON.

Implementasi dilakukan pada project pengelolaan artikel yang sudah dibuat sebelumnya. Fitur yang ditambahkan berupa halaman Demo REST API yang dapat digunakan untuk mengambil daftar artikel dan menambahkan artikel baru melalui komunikasi antara browser dan server.

## 2. Tujuan Praktikum

Tujuan dari praktikum ini adalah:

1. Memahami konsep dasar REST API.
2. Memahami penggunaan JSON sebagai format pertukaran data.
3. Membuat endpoint API menggunakan PHP.
4. Memahami penggunaan metode HTTP GET dan POST.
5. Mengimplementasikan Fetch API menggunakan JavaScript.
6. Mengambil dan mengirim data tanpa memuat ulang seluruh halaman.
7. Menerapkan validasi data pada aplikasi.
8. Memahami penggunaan HTTP status code.
9. Menerapkan autentikasi pada proses pengiriman data melalui API.

## 3. Alat dan Bahan

Alat dan bahan yang digunakan dalam pengerjaan praktikum ini antara lain:

- Laptop atau komputer.
- Sistem operasi Windows.
- XAMPP.
- Apache Web Server.
- MySQL atau MariaDB.
- PHP.
- HTML.
- CSS.
- JavaScript.
- Visual Studio Code.
- Google Chrome atau Microsoft Edge.
- GitHub.

## 4. Teknologi yang Digunakan

### 4.1 PHP

PHP digunakan untuk membuat endpoint API, memproses request dari browser, melakukan validasi, serta menghubungkan aplikasi dengan database.

### 4.2 REST API

REST API digunakan sebagai penghubung antara client dan server agar keduanya dapat saling bertukar data melalui HTTP request.

### 4.3 JSON

JSON digunakan sebagai format pertukaran data antara browser dan server. Data yang dikirim maupun diterima disusun dalam bentuk objek atau array JSON.

### 4.4 Fetch API

Fetch API digunakan untuk melakukan komunikasi dengan endpoint API melalui JavaScript. Dengan menggunakan Fetch API, data dapat diambil dan dikirim tanpa harus memuat ulang seluruh halaman.

### 4.5 MySQL

MySQL digunakan untuk menyimpan data artikel dan data lain yang dibutuhkan oleh aplikasi.

## 5. Struktur Project

Project Praktikum 12 merupakan pengembangan dari project praktikum sebelumnya. Beberapa file ditambahkan untuk mendukung penggunaan REST API dan Fetch API.

Struktur bagian utama project adalah sebagai berikut:

```text
lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   └── js/
│       └── artikel-api.js
│
├── class/
│
├── module/
│   └── artikel/
│       └── api-demo.php
│
├── screenshot/
│   ├── 01-halaman-demo-api.webp
│   ├── 02-post-artikel-berhasil.webp
│   ├── 03-get-fetch-muat-ulang.webp
│   ├── 04-endpoint-get-json.webp
│   ├── 05-network-fetch-request.webp
│   ├── 06-network-get-headers-200.webp
│   ├── 07-network-post-status-201.webp
│   ├── 08-network-post-headers-201.webp
│   ├── 09-post-tanpa-login-401.webp
│   └── 10-validasi-html-browser.webp
│
├── config.php
├── database.sql
├── functions.php
├── index.php
├── .htaccess
└── README.md
```

Keterangan file penting:

- `api/artikel.php` digunakan sebagai endpoint REST API untuk memproses request artikel.
- `assets/js/artikel-api.js` berisi kode JavaScript untuk menjalankan Fetch API.
- `module/artikel/api-demo.php` merupakan halaman demonstrasi penggunaan REST API.
- `screenshot/` berisi bukti dokumentasi pengerjaan dan pengujian.
- `config.php` berisi konfigurasi aplikasi dan koneksi database.
- `index.php` merupakan file utama aplikasi.

## 6. Implementasi REST API

### 6.1 Pembuatan Endpoint API

Endpoint API dibuat pada file `api/artikel.php`.

Endpoint ini bertugas menerima request dari browser, memproses permintaan, berkomunikasi dengan database, dan mengembalikan hasil dalam format JSON.

Alamat endpoint yang digunakan:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Metode HTTP yang digunakan pada pengujian utama:

| Metode | Fungsi |
|---|---|
| GET | Mengambil daftar artikel |
| POST | Menambahkan artikel baru |

### 6.2 Format Respons JSON

Server memberikan respons dalam format JSON agar data dapat dibaca dan diproses oleh JavaScript.

Contoh struktur respons ketika pengambilan data berhasil:

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "judul": "Contoh Artikel"
        }
    ]
}
```

Data pada contoh tersebut hanya menggambarkan bentuk respons. Isi data sebenarnya mengikuti artikel yang tersimpan di database.

## 7. Implementasi Fetch API

### 7.1 Pengambilan Data Menggunakan GET

Metode GET digunakan untuk mengambil daftar artikel dari server.

Ketika halaman Demo REST API dibuka, JavaScript menjalankan request GET menuju endpoint API. Server kemudian mengambil data artikel dan mengirimkannya kembali dalam format JSON.

Data yang diterima ditampilkan pada halaman menggunakan JavaScript tanpa perlu melakukan reload seluruh halaman.

### 7.2 Pengiriman Data Menggunakan POST

Metode POST digunakan untuk mengirimkan data artikel baru ke server.

Pengguna mengisi formulir artikel yang tersedia pada halaman Demo REST API. Setelah formulir dikirim, JavaScript mengambil nilai dari setiap kolom dan mengirimkannya ke endpoint menggunakan Fetch API.

Data yang dimasukkan meliputi:

- Judul artikel.
- Kategori.
- Status artikel.
- Tag.
- Tanggal.
- Isi artikel.

Apabila data berhasil diproses, server memberikan respons dengan status HTTP 201 Created.

Setelah proses penyimpanan berhasil, daftar artikel dimuat kembali sehingga artikel yang baru ditambahkan dapat langsung terlihat pada halaman.

### 7.3 Penanganan Pesan

Aplikasi memberikan informasi kepada pengguna berdasarkan hasil proses yang dilakukan.

Beberapa kondisi yang ditangani yaitu:

- Ketika data sedang dimuat.
- Ketika artikel berhasil ditambahkan.
- Ketika proses penyimpanan gagal.
- Ketika pengguna belum login.
- Ketika terjadi kesalahan komunikasi dengan server.

## 8. Validasi dan Keamanan

### 8.1 Validasi Formulir

Validasi formulir digunakan untuk membantu memastikan bahwa data yang dimasukkan sudah sesuai sebelum dikirimkan.

Pada formulir terdapat kolom yang wajib diisi, seperti judul artikel dan isi artikel. Apabila kolom wajib belum diisi, browser akan menampilkan peringatan kepada pengguna.

### 8.2 Validasi Server

Selain validasi pada browser, server juga melakukan pemeriksaan terhadap data yang diterima melalui endpoint API.

Pemeriksaan dilakukan untuk memastikan request dan data yang dikirim sesuai dengan ketentuan sebelum diproses lebih lanjut.

### 8.3 Autentikasi Pengguna

Proses pengiriman data melalui metode POST memerlukan pengguna yang sudah login.

Apabila pengguna belum login, server akan menolak request dan memberikan respons HTTP 401 Unauthorized.

Hal ini dilakukan agar proses penambahan artikel tidak dapat dilakukan oleh pengguna yang belum memiliki sesi login.

### 8.4 HTTP Status Code

HTTP status code digunakan untuk menunjukkan hasil pemrosesan request oleh server.

| Status Code | Keterangan |
|---|---|
| 200 OK | Request berhasil |
| 201 Created | Data berhasil dibuat |
| 400 Bad Request | Request atau data tidak sesuai |
| 401 Unauthorized | Pengguna belum login |
| 403 Forbidden | Akses ditolak |
| 404 Not Found | Data tidak ditemukan |
| 405 Method Not Allowed | Metode HTTP tidak diizinkan |
| 500 Internal Server Error | Terjadi kesalahan pada server |

## 9. Langkah Menjalankan Project

Berikut langkah-langkah untuk menjalankan aplikasi:

1. Pastikan XAMPP sudah terinstal pada komputer.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder project `lab10_php_oop` di dalam folder `htdocs`.
4. Pastikan konfigurasi database sudah sesuai dengan pengaturan MySQL.
5. Siapkan database yang digunakan oleh project.
6. Jika database belum tersedia, import file SQL project melalui phpMyAdmin.
7. Buka browser.
8. Masukkan alamat berikut:

```text
http://localhost/lab10_php_oop/
```

9. Login menggunakan akun yang sudah terdaftar.
10. Buka halaman Demo REST API melalui aplikasi.

Untuk mengakses endpoint API secara langsung, gunakan alamat:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

## 10. Pengujian Aplikasi

Pengujian dilakukan secara langsung melalui browser dengan bantuan Developer Tools, khususnya tab Network.

### 10.1 Pengujian GET

Pengujian GET dilakukan dengan membuka halaman Demo REST API dan menggunakan tombol Muat Ulang.

Browser mengirimkan request ke endpoint API untuk mengambil daftar artikel. Hasilnya, data artikel dapat ditampilkan kembali pada halaman.

### 10.2 Pengujian POST

Pengujian POST dilakukan dengan mengisi formulir artikel dan menekan tombol untuk menyimpan data.

Hasil pengujian menunjukkan bahwa artikel berhasil ditambahkan dan muncul pada daftar artikel.

### 10.3 Pengujian Endpoint JSON

Endpoint API dibuka secara langsung melalui browser untuk melihat respons yang diberikan oleh server.

Hasilnya, endpoint dapat memberikan data dalam format JSON.

### 10.4 Pengujian Melalui Network

Developer Tools digunakan untuk melihat proses komunikasi antara browser dan server.

Informasi yang diperiksa meliputi Request URL, Request Method, Status Code, dan Content-Type.

Hasil pemeriksaan menunjukkan bahwa request GET mendapatkan status 200 OK dan request POST yang berhasil mendapatkan status 201 Created.

### 10.5 Pengujian Tanpa Login

Pengujian dilakukan dengan logout terlebih dahulu, kemudian mencoba melakukan request POST.

Hasilnya, server menolak request karena pengguna belum login dan memberikan status HTTP 401 Unauthorized.

### 10.6 Pengujian Validasi Formulir

Pengujian dilakukan dengan membiarkan kolom judul kosong.

Browser menampilkan peringatan bahwa kolom tersebut wajib diisi. Validasi ini berjalan pada sisi browser sehingga request tidak diteruskan ke server.

## 11. Dokumentasi Bukti Screenshot

Berikut merupakan dokumentasi hasil pengerjaan dan pengujian Praktikum 12. Seluruh bukti screenshot disimpan di dalam folder `screenshot/`.

### 11.1 Halaman Demo REST API

Screenshot berikut menunjukkan tampilan halaman Demo REST API yang digunakan untuk melakukan pengelolaan artikel.

![Halaman Demo REST API](./screenshot/01-halaman-demo-api.webp)

### 11.2 POST Artikel Berhasil

Pengujian ini menunjukkan proses penambahan artikel melalui formulir. Setelah data dikirim, aplikasi menampilkan informasi bahwa artikel berhasil ditambahkan.

![POST Artikel Berhasil](./screenshot/02-post-artikel-berhasil.webp)

### 11.3 GET Fetch Muat Ulang

Pengujian GET dilakukan dengan menggunakan tombol Muat Ulang. Data artikel berhasil diambil kembali menggunakan Fetch API.

![GET Fetch Muat Ulang](./screenshot/03-get-fetch-muat-ulang.webp)

### 11.4 Endpoint GET JSON

Screenshot ini menunjukkan hasil akses endpoint API secara langsung melalui browser. Respons yang diberikan oleh server menggunakan format JSON.

![Endpoint GET JSON](./screenshot/04-endpoint-get-json.webp)

### 11.5 Network Fetch Request

Pemeriksaan dilakukan melalui tab Network pada Developer Tools untuk melihat request yang dikirim menggunakan Fetch API.

![Network Fetch Request](./screenshot/05-network-fetch-request.webp)

### 11.6 Network GET Headers 200

Screenshot berikut menunjukkan detail request GET melalui tab Network. Request berhasil diproses dengan status HTTP 200 OK.

![Network GET Headers 200](./screenshot/06-network-get-headers-200.webp)

### 11.7 Network POST Status 201

Pengujian POST berhasil dilakukan dan server memberikan status HTTP 201 Created sebagai tanda bahwa data berhasil dibuat.

![Network POST Status 201](./screenshot/07-network-post-status-201.webp)

### 11.8 Network POST Headers 201

Screenshot berikut memperlihatkan detail request POST dan informasi status HTTP 201 Created pada bagian Headers.

![Network POST Headers 201](./screenshot/08-network-post-headers-201.webp)

### 11.9 POST Tanpa Login 401

Pengujian dilakukan ketika pengguna belum login. Server menolak request POST dan memberikan respons HTTP 401 Unauthorized.

![POST Tanpa Login 401](./screenshot/09-post-tanpa-login-401.webp)

### 11.10 Validasi HTML Browser

Pengujian validasi dilakukan dengan membiarkan kolom judul kosong. Browser menampilkan peringatan bahwa kolom tersebut wajib diisi.

![Validasi HTML Browser](./screenshot/10-validasi-html-browser.webp)

## 12. Hasil Pengujian

Berdasarkan pengujian yang telah dilakukan, diperoleh hasil sebagai berikut:

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Membuka halaman Demo REST API | Berhasil |
| 2 | Menambahkan artikel menggunakan POST | Berhasil |
| 3 | Mengambil data artikel menggunakan GET | Berhasil |
| 4 | Mengakses endpoint dalam format JSON | Berhasil |
| 5 | Memeriksa request GET melalui Network | Berhasil, status 200 |
| 6 | Memeriksa request POST melalui Network | Berhasil, status 201 |
| 7 | Melakukan POST tanpa login | Ditolak, status 401 |
| 8 | Validasi kolom judul kosong pada browser | Berhasil |
| 9 | Membuktikan respons server 400 melalui request API | Belum diuji |
| 10 | Melampirkan bukti data melalui phpMyAdmin | Belum disertakan |

Dari hasil tersebut, fitur utama REST API dan Fetch API sudah dapat dijalankan. Browser berhasil mengambil dan mengirim data melalui endpoint API, serta menerima respons dari server sesuai dengan proses yang dilakukan.

Untuk pengujian input kosong, bukti yang tersedia menunjukkan validasi dari sisi browser. Pengujian tersebut belum membuktikan bahwa server mengembalikan status HTTP 400 Bad Request.

## 13. Kendala dan Solusi

Selama pengerjaan praktikum, terdapat beberapa hal yang perlu diperhatikan.

### 13.1 Menjalankan Project pada Localhost

Project harus ditempatkan pada folder `htdocs` agar dapat dijalankan melalui Apache.

Solusinya adalah memastikan lokasi folder project sudah benar dan Apache dalam keadaan aktif.

### 13.2 Mengakses Endpoint API

Endpoint API harus menggunakan alamat yang sesuai dengan lokasi project.

Solusinya adalah memeriksa kembali URL endpoint dan memastikan konfigurasi routing aplikasi sudah berjalan.

### 13.3 Memeriksa Request Fetch API

Untuk mengetahui apakah request berhasil diproses, diperlukan pemeriksaan melalui Developer Tools.

Solusinya adalah membuka tab Network, memilih Fetch/XHR, kemudian melihat status request dan respons dari server.

## 14. Kesimpulan

Berdasarkan pengerjaan Praktikum 12, saya dapat memahami penggunaan REST API sebagai penghubung antara halaman web dengan server melalui pertukaran data menggunakan format JSON.

Pada project ini, endpoint API dibuat menggunakan PHP dan dihubungkan dengan Fetch API melalui JavaScript. Metode GET digunakan untuk mengambil data artikel, sedangkan metode POST digunakan untuk menambahkan artikel baru.

Dari pengujian yang telah dilakukan, proses pengambilan dan penambahan artikel berhasil dijalankan. Data dapat ditampilkan kembali tanpa harus memuat ulang seluruh halaman. Selain itu, sistem autentikasi juga berhasil membatasi proses penambahan artikel ketika pengguna belum login.

Melalui praktikum ini, saya mendapatkan pemahaman mengenai komunikasi antara client dan server, penggunaan HTTP status code, validasi data, serta penerapan Fetch API dalam pengembangan aplikasi web.

## 15. Penutup

Demikian dokumentasi pengerjaan Praktikum 12 mengenai Integrasi API REST, JSON, Fetch API, dan AJAX.

Project ini merupakan pengembangan dari praktikum sebelumnya dengan penambahan fitur komunikasi data antara browser dan server. Semoga hasil pengerjaan ini dapat menjadi bahan pembelajaran untuk memahami penerapan REST API pada aplikasi web berbasis PHP.
