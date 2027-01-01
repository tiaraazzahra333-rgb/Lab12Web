
# PRAKTIKUM 12
# INTEGRASI API REST, JSON, FETCH API, DAN AJAX

**Mata Kuliah:** Pemrograman Web  
**Nama:** Tiara Az Zahra  
**NIM:** 312510070  
**Program Studi:** Teknik Informatika  
**Universitas:** Universitas Pelita Bangsa  

---

## 1. Pendahuluan

Pada Praktikum 12 ini, saya melanjutkan pengembangan aplikasi web dari praktikum sebelumnya dengan menambahkan fitur integrasi REST API, JSON, dan Fetch API. Pengembangan dilakukan pada project yang sudah dibuat sebelumnya, sehingga fitur yang ditambahkan tetap terhubung dengan sistem pengelolaan artikel yang sudah tersedia.

Pada praktikum ini, saya mempelajari bagaimana browser dapat berkomunikasi dengan server untuk mengambil dan mengirim data tanpa harus memuat ulang seluruh halaman. Komunikasi tersebut dilakukan menggunakan Fetch API, sedangkan data yang dikirim dan diterima menggunakan format JSON.

Fitur yang dibuat diterapkan pada halaman Demo REST API. Melalui halaman tersebut, pengguna dapat melihat daftar artikel, menambahkan artikel baru, serta memuat ulang data secara langsung. Sistem juga dilengkapi dengan validasi data dan pemeriksaan login untuk membatasi proses perubahan data.

## 2. Tujuan Praktikum

Tujuan dari praktikum ini adalah:

1. Memahami konsep dasar REST API dalam pengembangan aplikasi web.
2. Memahami penggunaan format JSON untuk pertukaran data antara client dan server.
3. Membuat endpoint API menggunakan PHP.
4. Menggunakan metode HTTP seperti GET dan POST dalam komunikasi API.
5. Mengimplementasikan Fetch API untuk mengambil dan mengirim data.
6. Menampilkan hasil komunikasi API tanpa memuat ulang seluruh halaman.
7. Menerapkan validasi data pada sisi client dan server.
8. Memahami penggunaan HTTP status code sebagai respons dari server.
9. Menerapkan pemeriksaan autentikasi pada proses perubahan data.

## 3. Alat dan Bahan

Alat dan bahan yang digunakan dalam pengerjaan praktikum ini yaitu:

- Laptop atau komputer.
- Sistem operasi Windows.
- XAMPP sebagai web server lokal.
- Apache sebagai web server.
- MySQL/MariaDB sebagai database.
- PHP sebagai bahasa pemrograman server-side.
- HTML dan CSS untuk membuat tampilan halaman.
- JavaScript untuk menjalankan Fetch API.
- Google Chrome atau Microsoft Edge sebagai browser.
- Visual Studio Code sebagai editor kode.
- GitHub sebagai tempat penyimpanan project dan dokumentasi.

## 4. Teknologi yang Digunakan

### 4.1 PHP

PHP digunakan untuk membuat endpoint API dan menghubungkan aplikasi dengan database. PHP juga digunakan untuk memproses request yang dikirim oleh browser.

### 4.2 REST API

REST API digunakan sebagai penghubung antara halaman web dengan server. Pada project ini, endpoint API dibuat untuk mengelola data artikel.

### 4.3 JSON

JSON merupakan format pertukaran data yang digunakan ketika browser mengirim data ke server maupun ketika server memberikan respons kepada browser.

### 4.4 Fetch API

Fetch API digunakan pada JavaScript untuk melakukan request ke endpoint API. Dengan menggunakan Fetch API, data dapat diambil dan dikirim tanpa harus memuat ulang seluruh halaman.

### 4.5 MySQL

MySQL digunakan untuk menyimpan data pengguna, kategori, dan artikel agar data yang dikelola dapat tersimpan di dalam database.

## 5. Struktur Project

Project Praktikum 12 masih menggunakan project dari praktikum sebelumnya. Beberapa file dan folder ditambahkan untuk mendukung penggunaan REST API dan Fetch API.

Struktur folder utama project adalah sebagai berikut:

```text
lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   ├── js/
│   │   └── artikel-api.js
│   └── style.css
│
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
│
├── module/
│   ├── admin/
│   ├── artikel/
│   │   ├── api-demo.php
│   │   ├── form.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   ├── auth/
│   ├── dashboard/
│   ├── kategori/
│   └── profil/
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
├── database_p11.sql
├── functions.php
├── index.php
├── .htaccess
└── README.md
```

Keterangan beberapa file penting:

- `api/artikel.php` merupakan endpoint REST API yang bertugas menerima request dan memberikan respons dalam format JSON.
- `assets/js/artikel-api.js` berisi kode JavaScript untuk menjalankan Fetch API.
- `module/artikel/api-demo.php` merupakan halaman demonstrasi pengelolaan artikel menggunakan Fetch API.
- `class/Database.php` digunakan untuk mengelola koneksi dan operasi database.
- `class/Auth.php` digunakan untuk melakukan pemeriksaan autentikasi pengguna.
- `config.php` berisi pengaturan koneksi database.
- `screenshot/` berisi dokumentasi hasil pengujian Praktikum 12.

## 6. Implementasi REST API

### 6.1 Pembuatan Endpoint API

Endpoint API dibuat pada file:

```text
api/artikel.php
```

Endpoint tersebut digunakan untuk menangani komunikasi antara browser dengan server. Ketika browser mengirimkan request, server akan memproses request tersebut dan memberikan respons dalam format JSON.

Alamat endpoint yang digunakan:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Endpoint ini mendukung beberapa metode HTTP, yaitu:

| Metode | Fungsi |
|---|---|
| GET | Mengambil data artikel |
| POST | Menambahkan artikel baru |
| PUT | Memperbarui seluruh data artikel |
| PATCH | Memperbarui sebagian data artikel |
| DELETE | Menghapus artikel |

Pada pengujian utama praktikum ini, metode yang digunakan adalah GET dan POST. Metode PUT, PATCH, dan DELETE juga tersedia sebagai pengembangan tambahan pada endpoint.

### 6.2 Respons JSON

Setiap respons dari endpoint API menggunakan format JSON dengan Content-Type:

```text
application/json; charset=utf-8
```

Contoh bentuk respons ketika data berhasil diambil:

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "judul": "Contoh Artikel",
            "kategori_id": 1,
            "kategori": "Teknologi",
            "status": "terbit",
            "tag": "teknologi",
            "isi": "Isi artikel",
            "tanggal": "2026-12-30"
        }
    ]
}
```

Data di atas merupakan contoh struktur respons JSON. Isi data yang sebenarnya mengikuti data artikel yang tersimpan pada database.

## 7. Implementasi Fetch API

### 7.1 Pengambilan Data Menggunakan GET

Metode GET digunakan untuk mengambil daftar artikel dari server.

Ketika halaman Demo REST API dibuka, JavaScript akan menjalankan request GET ke endpoint API. Server kemudian mengambil data artikel dari database dan mengembalikannya dalam format JSON.

Data yang diterima akan ditampilkan pada halaman tanpa perlu melakukan refresh secara keseluruhan.

### 7.2 Pengiriman Data Menggunakan POST

Metode POST digunakan untuk mengirimkan data artikel baru ke server.

Data yang dimasukkan melalui formulir akan dikumpulkan oleh JavaScript, kemudian dikirim menggunakan Fetch API dalam format JSON.

Data yang dikirim meliputi:

- Judul artikel.
- Kategori artikel.
- Status artikel.
- Tag artikel.
- Tanggal artikel.
- Isi artikel.

Apabila data berhasil diproses dan disimpan, server akan memberikan respons HTTP 201 Created.

Setelah proses penyimpanan berhasil, daftar artikel akan dimuat kembali agar artikel yang baru ditambahkan langsung terlihat pada halaman.

### 7.3 Menampilkan Pesan kepada Pengguna

Halaman Demo REST API juga dilengkapi dengan pesan untuk memberikan informasi mengenai proses yang sedang berlangsung.

Beberapa kondisi yang ditangani antara lain:

- Menampilkan pesan ketika data sedang dimuat.
- Menampilkan pesan ketika artikel berhasil ditambahkan.
- Menampilkan pesan ketika proses penyimpanan gagal.
- Menampilkan pesan ketika pengguna belum login.
- Menampilkan pesan ketika terjadi kesalahan komunikasi dengan server.

Dengan adanya pesan tersebut, pengguna dapat mengetahui hasil dari setiap proses yang dilakukan.

## 8. Validasi dan Keamanan

Pada project ini, validasi dilakukan untuk membantu memastikan data yang dikirim sesuai dengan ketentuan.

### 8.1 Validasi pada Browser

Formulir artikel menggunakan atribut HTML seperti `required` untuk memastikan beberapa kolom wajib diisi.

Kolom yang wajib diisi antara lain:

- Judul artikel.
- Kategori.
- Tanggal.
- Isi artikel.

Jika kolom wajib masih kosong, browser akan menampilkan peringatan dan menahan pengiriman formulir.

### 8.2 Validasi pada Server

Validasi juga dilakukan pada file `api/artikel.php`. Server memeriksa data JSON yang diterima sebelum melakukan proses penyimpanan.

Beberapa pemeriksaan yang diterapkan yaitu:

- Memastikan body request berupa JSON yang valid.
- Memastikan kolom wajib tersedia.
- Memeriksa judul agar tidak melebihi batas karakter.
- Memeriksa kategori yang dikirim.
- Memastikan status artikel sesuai pilihan yang tersedia.
- Memeriksa format tanggal.
- Menolak kolom yang tidak dikenali.

Jika data tidak sesuai, server memberikan respons dengan status HTTP 400 Bad Request.

### 8.3 Pemeriksaan Login

Proses perubahan data melalui API hanya dapat dilakukan oleh pengguna yang sudah login.

Apabila pengguna belum login dan mencoba melakukan request untuk menambahkan atau mengubah data, server akan memberikan respons:

```json
{
    "success": false,
    "message": "Silakan login terlebih dahulu."
}
```

Respons tersebut menggunakan status HTTP 401 Unauthorized.

Selain pemeriksaan login, endpoint juga memeriksa token CSRF untuk membantu melindungi proses perubahan data dari request yang tidak sesuai.

### 8.4 HTTP Status Code

Beberapa HTTP status code yang digunakan pada endpoint API yaitu:

| Status Code | Keterangan |
|---|---|
| 200 OK | Request berhasil diproses |
| 201 Created | Data baru berhasil dibuat |
| 400 Bad Request | Data atau request tidak sesuai |
| 401 Unauthorized | Pengguna belum login |
| 403 Forbidden | Token CSRF tidak valid |
| 404 Not Found | Data yang dicari tidak ditemukan |
| 405 Method Not Allowed | Metode HTTP tidak diizinkan |
| 500 Internal Server Error | Terjadi kesalahan pada server |

## 9. Langkah Menjalankan Project

Berikut langkah-langkah untuk menjalankan project pada komputer:

1. Pastikan XAMPP sudah terinstal.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Letakkan folder project `lab10_php_oop` di dalam folder `htdocs`.
4. Pastikan pengaturan database pada file `config.php` sudah sesuai dengan konfigurasi MySQL di komputer.
5. Buat atau siapkan database yang digunakan oleh project.
6. Import file database yang dibutuhkan melalui phpMyAdmin.
7. Pastikan tabel pengguna, kategori, dan artikel sudah tersedia.
8. Buka browser.
9. Masukkan alamat berikut:

```text
http://localhost/lab10_php_oop/
```

10. Login menggunakan akun yang sudah terdaftar.
11. Buka halaman Demo REST API melalui menu yang tersedia pada aplikasi.

Untuk mengakses endpoint API secara langsung, gunakan alamat:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

## 10. Pengujian Aplikasi

Pengujian dilakukan secara langsung melalui browser dengan bantuan Developer Tools, khususnya tab Network.

Pengujian ini bertujuan untuk memastikan bahwa request dari browser dapat diterima oleh server dan mendapatkan respons sesuai dengan proses yang dilakukan.

### 10.1 Pengujian Halaman Demo REST API

Halaman Demo REST API dibuka melalui aplikasi yang sudah berjalan pada localhost.

Pada halaman ini tersedia formulir untuk menambahkan artikel dan bagian untuk menampilkan daftar artikel.

### 10.2 Pengujian POST

Pengujian POST dilakukan dengan mengisi formulir artikel menggunakan data yang diperlukan.

Setelah tombol Simpan Artikel ditekan, data dikirim ke server melalui Fetch API.

Hasil pengujian menunjukkan bahwa artikel berhasil ditambahkan dan aplikasi menampilkan pesan keberhasilan.

### 10.3 Pengujian GET

Pengujian GET dilakukan dengan menekan tombol Muat Ulang pada halaman Demo REST API.

Aplikasi mengirim request GET ke endpoint API. Data artikel kemudian diambil dari server dan ditampilkan kembali pada halaman.

### 10.4 Pengujian Endpoint JSON

Endpoint API juga diuji dengan membukanya secara langsung melalui browser.

Hasilnya, server memberikan respons dalam format JSON yang berisi informasi artikel.

### 10.5 Pengujian Melalui Network

Developer Tools digunakan untuk melihat request yang dikirim oleh Fetch API.

Pada tab Network, request dapat diperiksa melalui beberapa informasi, seperti:

- Request URL.
- Request Method.
- Status Code.
- Content-Type.
- Response dari server.

Dari hasil pengujian, request GET mendapatkan status 200 OK dan request POST yang berhasil mendapatkan status 201 Created.

### 10.6 Pengujian Tanpa Login

Pengujian berikutnya dilakukan dengan logout terlebih dahulu, kemudian mencoba melakukan request POST.

Hasil pengujian menunjukkan bahwa server menolak request tersebut dengan status HTTP 401 Unauthorized.

Aplikasi juga menampilkan pesan bahwa pengguna harus login terlebih dahulu sebelum melakukan proses penyimpanan artikel.

### 10.7 Pengujian Validasi Formulir

Pengujian validasi dilakukan dengan mencoba mengirim formulir ketika kolom judul belum diisi.

Browser menampilkan peringatan bahwa kolom tersebut wajib diisi.

Validasi ini merupakan validasi HTML pada sisi browser. Karena browser menghentikan pengiriman formulir, pengujian tersebut belum membuktikan respons HTTP 400 dari server.

## 11. Bukti Screenshot

Dokumentasi hasil pengerjaan dan pengujian disimpan pada folder `screenshot/`.

Berikut daftar screenshot yang disertakan dalam project:

| No. | Nama File | Keterangan |
|---|---|---|
| 1 | `01-halaman-demo-api.webp` | Tampilan halaman Demo REST API dan formulir pengelolaan artikel. |
| 2 | `02-post-artikel-berhasil.webp` | Bukti artikel berhasil ditambahkan melalui formulir. |
| 3 | `03-get-fetch-muat-ulang.webp` | Bukti daftar artikel berhasil dimuat ulang menggunakan Fetch API. |
| 4 | `04-endpoint-get-json.webp` | Tampilan endpoint API yang memberikan respons JSON. |
| 5 | `05-network-fetch-request.webp` | Daftar request Fetch API pada tab Network. |
| 6 | `06-network-get-headers-200.webp` | Detail request GET dengan status 200 OK. |
| 7 | `07-network-post-status-201.webp` | Bukti request POST dengan status 201. |
| 8 | `08-network-post-headers-201.webp` | Detail request POST dengan status 201 Created. |
| 9 | `09-post-tanpa-login-401.webp` | Bukti request POST tanpa login ditolak dengan status 401 Unauthorized. |
| 10 | `10-validasi-html-browser.webp` | Bukti validasi formulir ketika kolom judul belum diisi. |

Seluruh screenshot tersebut digunakan sebagai dokumentasi proses pengerjaan dan pengujian fitur Praktikum 12.

## 12. Hasil Pengujian

Berdasarkan pengujian yang sudah dilakukan, diperoleh hasil sebagai berikut:

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Membuka halaman Demo REST API | Berhasil |
| 2 | Menambahkan artikel menggunakan POST | Berhasil |
| 3 | Mengambil data artikel menggunakan GET | Berhasil |
| 4 | Mengakses endpoint dan melihat respons JSON | Berhasil |
| 5 | Memeriksa request GET melalui Network | Berhasil, status 200 |
| 6 | Memeriksa request POST melalui Network | Berhasil, status 201 |
| 7 | Melakukan POST tanpa login | Berhasil ditolak, status 401 |
| 8 | Menguji validasi kolom judul kosong pada browser | Berhasil, validasi browser aktif |
| 9 | Membuktikan respons server 400 untuk input tidak valid | Belum diuji melalui request API |
| 10 | Melampirkan bukti data tersimpan melalui phpMyAdmin | Belum disertakan |

Dari hasil tersebut, fitur utama pengambilan dan pengiriman data menggunakan REST API dan Fetch API sudah dapat dijalankan.

Terdapat beberapa pengujian tambahan yang belum dilengkapi dengan bukti, yaitu pengujian respons server 400 secara langsung dan dokumentasi data pada phpMyAdmin. Hal tersebut dicatat agar hasil pengujian sesuai dengan bukti yang benar-benar tersedia.

## 13. Kendala dan Solusi

Selama proses pengerjaan Praktikum 12, terdapat beberapa hal yang perlu diperhatikan.

### 13.1 Menjalankan Project pada Localhost

Project harus diletakkan pada folder `htdocs` agar dapat dijalankan melalui Apache dari XAMPP.

Solusinya adalah memastikan lokasi folder project sudah benar dan Apache dalam keadaan aktif.

### 13.2 Memastikan Endpoint API Dapat Diakses

Endpoint API harus dapat diakses melalui browser dengan alamat yang sesuai.

Solusinya adalah memeriksa alamat endpoint dan memastikan konfigurasi routing aplikasi sudah berjalan dengan benar.

### 13.3 Memeriksa Request Fetch API

Untuk memastikan request berhasil dikirim, diperlukan pemeriksaan melalui Developer Tools.

Solusinya adalah membuka tab Network, memilih kategori Fetch/XHR, kemudian melihat status request dan respons dari server.

### 13.4 Validasi Formulir

Ketika kolom wajib belum diisi, browser akan menghentikan proses pengiriman formulir.

Hal tersebut merupakan perilaku validasi HTML yang memang digunakan untuk membantu pengguna melengkapi data sebelum dikirim.

## 14. Kesimpulan

Berdasarkan pengerjaan Praktikum 12, saya dapat memahami bagaimana REST API digunakan untuk menghubungkan halaman web dengan server melalui pertukaran data dalam format JSON.

Pada project ini, endpoint API berhasil dibuat menggunakan PHP dan dihubungkan dengan Fetch API melalui JavaScript. Metode GET digunakan untuk mengambil data artikel, sedangkan metode POST digunakan untuk menambahkan artikel baru ke dalam database.

Hasil pengujian menunjukkan bahwa proses pengambilan dan penambahan artikel dapat berjalan dengan baik. Data dapat ditampilkan kembali tanpa harus memuat ulang seluruh halaman. Selain itu, pemeriksaan login juga berhasil membatasi request POST ketika pengguna belum melakukan login.

Melalui praktikum ini, saya mendapatkan pemahaman lebih lanjut mengenai komunikasi antara client dan server, penggunaan HTTP status code, validasi data, serta penerapan Fetch API dalam pengembangan aplikasi web.

## 15. Penutup

Demikian dokumentasi pengerjaan Praktikum 12 mengenai Integrasi API REST, JSON, Fetch API, dan AJAX.

Project ini merupakan pengembangan dari praktikum sebelumnya dengan penambahan fitur komunikasi data antara browser dan server. Saya berharap hasil pengerjaan ini dapat menjadi bahan pembelajaran untuk memahami penerapan REST API pada aplikasi web berbasis PHP.
