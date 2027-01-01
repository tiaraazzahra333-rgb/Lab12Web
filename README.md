## 13. Bukti Screenshot Pengujian Praktikum 12

Seluruh bukti dokumentasi pengerjaan Praktikum 12 disimpan di dalam folder `screenshot/`. Screenshot ini digunakan untuk menunjukkan proses pengujian REST API, penggunaan Fetch API, serta respons yang diberikan oleh server ketika menerima request dari browser.

### 13.1 Daftar Bukti Screenshot

| No. | Nama File Screenshot | Keterangan |
|---|---|---|
| 1 | `01-halaman-demo-api.webp` | Tampilan halaman Demo REST API yang digunakan untuk mengelola artikel melalui Fetch API. |
| 2 | `02-post-artikel-berhasil.webp` | Bukti bahwa artikel berhasil ditambahkan melalui formulir pada halaman Demo REST API. |
| 3 | `03-get-fetch-muat-ulang.webp` | Bukti proses pengambilan data artikel menggunakan Fetch API setelah tombol Muat Ulang ditekan. |
| 4 | `04-endpoint-get-json.webp` | Tampilan hasil akses endpoint API yang mengembalikan data artikel dalam format JSON. |
| 5 | `05-network-fetch-request.webp` | Tampilan tab Network pada browser yang memperlihatkan request Fetch API. |
| 6 | `06-network-get-headers-200.webp` | Detail request GET dengan status HTTP 200 OK dan tipe konten JSON. |
| 7 | `07-network-post-status-201.webp` | Bukti request POST yang berhasil diproses dengan status HTTP 201 Created. |
| 8 | `08-network-post-headers-201.webp` | Detail request POST yang menunjukkan metode POST dan status HTTP 201 Created. |
| 9 | `09-post-tanpa-login-401.webp` | Bukti bahwa request POST tanpa login ditolak oleh server dengan status HTTP 401 Unauthorized. |
| 10 | `10-validasi-html-browser.webp` | Bukti validasi formulir pada browser ketika kolom judul belum diisi. |

### 13.2 Hasil Pengujian

Berdasarkan pengujian yang telah dilakukan, beberapa fungsi utama berhasil berjalan sesuai dengan tujuan praktikum, yaitu:

1. Endpoint API dapat diakses melalui browser dan memberikan respons dalam format JSON.
2. Request GET berhasil mengambil dan menampilkan daftar artikel.
3. Request POST berhasil mengirim data artikel ke server dan mendapatkan respons HTTP 201 Created.
4. Data artikel yang berhasil ditambahkan dapat ditampilkan kembali pada halaman Demo REST API.
5. Request POST ketika pengguna belum login ditolak oleh server dengan respons HTTP 401 Unauthorized.
6. Validasi HTML pada formulir berjalan ketika kolom yang wajib diisi masih kosong.

### 13.3 Catatan Hasil Pengujian

Pada pengujian input kosong, browser menampilkan peringatan bahwa kolom judul wajib diisi. Validasi tersebut berasal dari atribut `required` pada HTML sehingga request tidak diteruskan ke endpoint API.

Oleh karena itu, screenshot tersebut merupakan bukti validasi dari sisi browser dan belum dapat dijadikan bukti bahwa server telah mengembalikan status HTTP 400 Bad Request.

Bukti pemeriksaan data secara langsung melalui phpMyAdmin juga belum disertakan dalam kumpulan screenshot ini.

### 13.4 Kesimpulan Pengujian

Dari pengujian yang telah dilakukan, fitur utama integrasi REST API dan Fetch API sudah dapat digunakan. Browser berhasil mengambil data dari server, mengirim data artikel, serta menerima respons sesuai kondisi request. Selain itu, sistem autentikasi juga sudah membatasi proses penambahan artikel ketika pengguna belum melakukan login.
