# Bukti Screenshot Praktikum 12

Folder ini berisi dokumentasi hasil pengujian langsung aplikasi Praktikum 12 pada localhost. Nama file dibuat berurutan agar mudah dirujuk dari README utama.

## Daftar bukti

| No. | File | Keterangan |
|---|---|---|
| 1 | `01-halaman-demo-api.webp` | Halaman Demo REST API dan form pengelolaan artikel. |
| 2 | `02-post-artikel-berhasil.webp` | Pesan berhasil setelah artikel ditambahkan melalui form. |
| 3 | `03-get-fetch-muat-ulang.webp` | Daftar artikel tampil kembali setelah tombol Muat Ulang ditekan. |
| 4 | `04-endpoint-get-json.webp` | Endpoint `/api/artikel.php` mengembalikan data dalam format JSON. |
| 5 | `05-network-fetch-request.webp` | Daftar request Fetch pada tab Network; terlihat request dengan status 200 dan 201. |
| 6 | `06-network-get-headers-200.webp` | Detail request GET dengan status `200 OK` dan Content-Type JSON. |
| 7 | `07-network-post-status-201.webp` | Daftar request Network yang memperlihatkan request POST berstatus `201`. |
| 8 | `08-network-post-headers-201.webp` | Detail request POST dengan status `201 Created`. |
| 9 | `09-post-tanpa-login-401.webp` | POST saat pengguna logout ditolak dengan status `401`; halaman menampilkan pesan harus login. |
| 10 | `10-validasi-html-browser.webp` | Browser menahan pengiriman form karena judul wajib diisi. Ini bukti validasi HTML sisi client, bukan bukti respons API `400`. |

## Hasil pengujian yang sudah dibuktikan

- GET endpoint mengembalikan JSON dan status `200 OK`.
- Fetch GET berhasil memuat daftar artikel.
- POST berhasil membuat artikel dan mengembalikan `201 Created`.
- POST saat tidak login ditolak dengan `401 Unauthorized`.
- Validasi HTML browser aktif untuk kolom judul wajib.

## Pengujian yang belum memiliki screenshot

- Respons server `400 Bad Request` untuk input tidak valid belum terbukti. Pada screenshot `10-validasi-html-browser.webp`, browser menghentikan submit lebih dahulu karena atribut wajib isi (`required`), sehingga request tidak sampai ke endpoint.
- Bukti tabel artikel di phpMyAdmin belum disertakan.

Jangan menyebut dua hal tersebut sebagai pengujian yang sudah berhasil sebelum bukti server/database diambil.
