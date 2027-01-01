# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

- Nama  : Tiara Az Zahra
- NIM   : (isi NIM)
- Kelas : (isi kelas)

## Deskripsi
Di praktikum ini saya belajar OOP di PHP (class, object, constructor, visibility), lalu membuat class library `Form` dan `Database`. Dua class itu saya pakai di aplikasi CRUD artikel dan kategori yang strukturnya sudah modular. Semua halaman modul lewat `index.php`, jadi URL-nya lebih rapi, contohnya `/lab10_php_oop/artikel/tambah`.

## Kebutuhan
- XAMPP atau Laragon (PHP 8 ke atas, Apache, MySQL/MariaDB)
- Browser dan Visual Studio Code

## Cara instalasi
1. Taruh folder `lab10_php_oop` di `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, pilih menu Import, lalu import `database.sql`.
4. Cek `config.php`. Bawaannya user `root` tanpa password, database `latihan_oop`.
5. Buka `http://localhost/lab10_php_oop/`.

Kalau nama foldernya diganti, `RewriteBase` di `.htaccess` juga harus diganti.

## Database
| Tabel | Kolom |
|---|---|
| users | id, nama, email (unik) |
| kategori | id, nama (unik) |
| artikel | id, judul, kategori_id (relasi ke kategori), status, tag, isi, tanggal |

## Struktur folder
```
lab10_php_oop/
├── .htaccess          aturan URL rewrite
├── config.php         konfigurasi database
├── database.sql       script tabel
├── index.php          front controller / router
├── functions.php      fungsi bantu (escape, redirect, token)
├── class/             Form.php, Database.php
├── module/artikel/    index, tambah, ubah, hapus, form
├── module/kategori/   index, tambah, ubah, hapus, form
├── template/          header, sidebar, footer
├── assets/style.css
├── mobil.php          praktik class Mobil
├── mahasiswa.php      latihan 1
├── form_mahasiswa.php latihan 2 (form)
├── simpan.php         latihan 2 (penerima POST)
├── test_koneksi.php   latihan 3 (cek koneksi)
├── form_input.php     integrasi Form + Database (user)
└── produk.php         pengayaan class Produk
```

## Daftar route
| URL | Fungsi |
|---|---|
| /artikel/index | daftar artikel |
| /artikel/tambah | tambah artikel |
| /artikel/ubah/{id} | ubah artikel |
| /artikel/hapus/{id} | hapus artikel (hanya POST) |
| /kategori/index | daftar kategori |
| /kategori/tambah | tambah kategori |
| /kategori/ubah/{id} | ubah kategori |
| /kategori/hapus/{id} | hapus kategori (hanya POST) |

Route selain itu akan menampilkan halaman 404.

## Penjelasan singkat

**Class dan object.** Di `mobil.php` dan `mahasiswa.php`, property dibuat `private` supaya hanya bisa diubah lewat method. Waktu satu object diubah, object lainnya tetap sama.

**Class Form.** Object dibuat dulu, field ditambahkan dengan `addField()`, lalu ditampilkan dengan `displayForm()`. Tipenya: text, email, password, date, textarea, select, radio, checkbox. Saya tambahkan juga atribut `required` dan nilai default, jadi kalau validasi gagal isian tidak hilang (kecuali password).

**Class Database.** Koneksinya pakai MySQLi dan semua input masuk lewat prepared statement. Nama tabel dan kolom dibatasi dengan daftar di dalam class. Methodnya `query`, `get`, `find`, `insert`, `update`, `delete`.

**Routing.** `.htaccess` meneruskan URL ke `index.php`, lalu `PATH_INFO` dipecah jadi modul, halaman, dan id. Hanya route yang ada di whitelist yang dipanggil.

```
Browser -> Apache (.htaccess) -> index.php -> module -> template -> Browser
```

## Langkah pengujian
| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka mobil.php, mahasiswa.php, produk.php | data object tampil |
| 2 | Kirim form_mahasiswa.php | data tampil di simpan.php |
| 3 | Buka test_koneksi.php | "Koneksi database berhasil." |
| 4 | Tambah, ubah, hapus artikel | data berubah dan muncul pesan |
| 5 | Tambah, ubah, hapus kategori | data berubah dan muncul pesan |
| 6 | Tambah kategori yang namanya sama | ditolak |
| 7 | Hapus kategori yang masih dipakai | ditolak |
| 8 | Isi judul dengan tanda kutip dan `<b>` | tampil sebagai teks biasa |
| 9 | Daftar user dengan email yang sama | "Email sudah terdaftar." |
| 10 | Buka /admin/rahasia | 404 |

## Screenshot

### Class Mobil
![Class Mobil](screenshot/mobil.png)

### Class Form
![Class Form](screenshot/class-form.png)

### Penggunaan Form
![Penggunaan Form](screenshot/form.jpeg)

### Koneksi Database
![Koneksi Database](screenshot/koneksi.png)

### Struktur Direktori
![Struktur Direktori](screenshot/struktur.png)

### Struktur Direktori (template)
![Struktur Direktori (template)](screenshot/struktur-2.png)

### Template
![Template](screenshot/template.png)

### Routing
![Routing](screenshot/routing.png)

### Halaman 404
![Halaman 404](screenshot/404.png)

### Form Tambah Artikel
![Form Tambah Artikel](screenshot/crud-tambah.jpeg)

### Hasil Tambah Artikel
![Hasil Tambah Artikel](screenshot/crud.png)

### Hasil Ubah Artikel
![Hasil Ubah Artikel](screenshot/crud-ubah.png)

### Hasil Hapus Artikel
![Hasil Hapus Artikel](screenshot/crud-hapus.png)

## Kendala dan solusi
1. **Redirect setelah simpan.** `header()` tidak jalan kalau HTML sudah terkirim. Solusinya output modul ditampung dulu pakai `ob_start()`.
2. **Checkbox required.** Kalau `required` dipasang di semua checkbox, semuanya jadi wajib dicentang. Jadi atribut itu tidak saya pasang di checkbox.
3. **Hapus kategori error.** Kategori yang masih dipakai artikel ditolak foreign key. Errornya saya tangkap lalu diganti pesan yang jelas.
4. **ID kategori loncat.** Setelah gagal menambah nama yang sama, id berikutnya terlewat satu. Ternyata itu normal karena AUTO_INCREMENT, jadi link harus pakai id dari database, bukan ditebak.

5. **Not Found waktu buka project.** Foldernya masih di OneDrive, padahal XAMPP saya ada di `C:\xampp3`. Solusinya folder project dipindah ke `C:\xampp3\htdocs`.

## Jawaban pertanyaan pemahaman
1. Class itu cetakannya, object itu hasil cetakannya. `Mobil` adalah class, `$mobilA` adalah object.
2. Constructor dipakai untuk mengisi nilai awal. `__construct()` jalan otomatis saat object dibuat dengan `new`.
3. `public` bisa diakses dari mana saja, `private` hanya di class itu, `protected` di class itu dan turunannya.
4. `$this` menunjuk ke object yang sedang dipakai.
5. Karena file class cuma berisi deklarasi. Belum ada object yang dibuat atau method yang dipanggil.
6. `require_once` file Form, buat object `new Form()`, tambahkan field, lalu panggil `displayForm()`.
7. Mengurus koneksi dan operasi data (baca, tambah, ubah, hapus).
8. Supaya kalau pindah server cukup ubah `config.php`, dan password tidak tercampur dengan kode class.
9. Module berisi fitur tiap halaman, template berisi tampilan yang dipakai bersama.
10. Jadi satu pintu masuk yang menerima request dan menentukan halaman yang dipanggil.
11. Kalau yang diminta bukan file atau folder asli, `RewriteRule` mengarahkannya ke `index.php/path`.
12. Supaya pengguna tidak bisa memanggil file sembarangan lewat URL.
13. SQL injection adalah input yang disisipi perintah SQL. Prepared statement memisahkan query dan data, jadi input dianggap data saja.
14. Browser kirim request, Apache melakukan rewrite, router di `index.php` memilih modul, modul memakai class library, hasilnya dibungkus template lalu dikirim ke browser.
