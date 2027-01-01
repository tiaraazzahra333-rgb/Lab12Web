<?php
require_once __DIR__ . '/functions.php';
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: form_mahasiswa.php"); exit; }
$labels = ["nama" => "Nama", "email" => "Email", "tgl_lahir" => "Tanggal Lahir", "jenis_kelamin" => "Jenis Kelamin", "agama" => "Agama", "alamat" => "Alamat"];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main><h2>Data yang Dikirim</h2>
<table>
<?php foreach ($labels as $k => $l): ?>
<tr><th><?= $l ?></th><td><?= e(input($k) ?: "(kosong)") ?></td></tr>
<?php endforeach; ?>
<tr><th>Hobi</th><td><?= e(implode(", ", array_filter((array)($_POST["hobi"] ?? []), "is_string")) ?: "(tidak ada)") ?></td></tr>
<tr><th>Password</th><td><?= input("pass") !== "" ? "(terisi, tidak ditampilkan)" : "(kosong)" ?></td></tr>
</table>
<p><a href="form_mahasiswa.php">Kembali</a></p></main></body>
</html>
