
## 11. Bukti Screenshot Pengujian

Berikut merupakan dokumentasi hasil pengerjaan dan pengujian Praktikum 12. Seluruh screenshot disimpan di dalam folder `screenshot/`.

### 11.1 Halaman Demo REST API

Screenshot berikut menunjukkan tampilan halaman Demo REST API yang digunakan untuk melakukan pengelolaan artikel melalui Fetch API.

![Halaman Demo REST API](screenshot/01-halaman-demo-api.webp)

### 11.2 Pengujian POST Artikel Berhasil

Pengujian ini dilakukan dengan mengisi formulir artikel dan mengirimkan data menggunakan metode POST. Hasilnya, artikel berhasil ditambahkan.

![POST Artikel Berhasil](screenshot/02-post-artikel-berhasil.webp)

### 11.3 Pengujian GET Fetch Muat Ulang

Pengujian GET dilakukan dengan menekan tombol Muat Ulang. Data artikel berhasil diambil kembali dari server dan ditampilkan pada halaman.

![GET Fetch Muat Ulang](screenshot/03-get-fetch-muat-ulang.webp)

### 11.4 Pengujian Endpoint JSON

Endpoint API diakses secara langsung melalui browser untuk melihat respons data dalam format JSON.

![Endpoint GET JSON](screenshot/04-endpoint-get-json.webp)

### 11.5 Pemeriksaan Fetch API melalui Network

Pada bagian ini dilakukan pemeriksaan request Fetch API melalui Developer Tools pada tab Network.

![Network Fetch Request](screenshot/05-network-fetch-request.webp)

### 11.6 Pemeriksaan GET dengan Status 200

Hasil pemeriksaan menunjukkan bahwa request GET berhasil diproses oleh server dengan status HTTP 200 OK.

![Network GET Headers 200](screenshot/06-network-get-headers-200.webp)

### 11.7 Pemeriksaan POST dengan Status 201

Request POST berhasil diproses ketika data artikel dikirimkan melalui formulir.

![Network POST Status 201](screenshot/07-network-post-status-201.webp)

### 11.8 Detail POST Headers 201

Screenshot berikut menunjukkan detail request POST dengan status HTTP 201 Created.

![Network POST Headers 201](screenshot/08-network-post-headers-201.webp)

### 11.9 Pengujian POST Tanpa Login

Pengujian dilakukan ketika pengguna belum login. Server menolak request POST dan memberikan respons HTTP 401 Unauthorized.

![POST Tanpa Login 401](screenshot/09-post-tanpa-login-401.webp)

### 11.10 Pengujian Validasi Formulir

Pengujian dilakukan dengan membiarkan kolom judul kosong. Browser menampilkan peringatan karena kolom tersebut wajib diisi.

![Validasi HTML Browser](screenshot/10-validasi-html-browser.webp)
