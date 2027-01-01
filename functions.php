<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

// ambil input POST berupa teks (array ditolak)
function input($key) { $v = $_POST[$key] ?? ""; return is_string($v) ? trim($v) : ""; }

function notFound()
{
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

function redirect($to, $pesan)
{
    $_SESSION["pesan"] = $pesan;
    header("Location: " . BASE . "/" . $to);
    exit;
}

function token() { return $_SESSION["token"] ??= bin2hex(random_bytes(16)); }

// hapus hanya lewat POST + token
function cekHapus()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST" || !hash_equals(token(), input("token"))) {
        http_response_code(405);
        exit("Permintaan tidak valid.");
    }
}

function tombolHapus($url)
{
    return '<form method="post" action="' . e($url) . '" class="inline" onsubmit="return confirm(\'Yakin hapus data ini?\')">'
        . '<input type="hidden" name="token" value="' . token() . '"><button class="hapus">Hapus</button></form>';
}

function tampilError($errors)
{
    foreach ($errors as $err) echo '<p class="error">' . e($err) . '</p>';
}
