<?php
// Latihan 2: form dinamis. Data dikirim ke simpan.php
require_once __DIR__ . '/class/Form.php';
$form = new Form("simpan.php", "Simpan Data");
$r = ["required" => true];
$pilih = fn(array $a) => array_combine($a, $a);
$form->addField("nama", "Nama Lengkap", "text", [], $r);
$form->addField("email", "Email", "email", [], $r);
$form->addField("pass", "Password", "password", [], $r);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], $r);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], $r);
$form->addField("agama", "Agama", "select", $pilih(["Islam", "Kristen", "Katolik", "Hindu", "Budha"]), $r + ["value" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", $pilih(["Membaca", "Coding", "Traveling"]));
$form->addField("alamat", "Alamat Lengkap", "textarea", [], $r + ["value" => "Indonesia"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body><main><h2>Form Input Mahasiswa</h2><?php $form->displayForm(); ?></main></body>
</html>
