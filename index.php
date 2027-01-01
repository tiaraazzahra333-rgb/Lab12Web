<?php
// session harus dimulai paling awal, sebelum ada output
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/class/Auth.php";

// BASE otomatis mengikuti nama folder project
$base = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/");
define("BASE", $base);

// Router menerima parameter route dari .htaccess.
 // PATH_INFO tetap disediakan sebagai fallback.
$path = $_GET["route"] ?? ($_SERVER["PATH_INFO"] ?? "/artikel/index");
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";
$id     = (int)($segments[2] ?? 0);

// whitelist route
$routes = [];
foreach (["artikel", "kategori"] as $m) {
    foreach (["index", "tambah", "ubah", "hapus"] as $p) {
        $routes["$m/$p"] = __DIR__ . "/module/$m/$p.php";
    }
}
$routes += [
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];
$key = "$module/$page";

// pemeriksaan hak akses di sisi server
$protectedRoutes = ["dashboard/index", "profil/index"];
foreach (["artikel", "kategori"] as $m) {
    array_push($protectedRoutes, "$m/tambah", "$m/ubah", "$m/hapus");
}
if (in_array($key, $protectedRoutes, true)) Auth::requireLogin();
if ($key === "admin/kelola") Auth::requireRole("admin");

// semua form POST wajib membawa token (anti CSRF)
if ($_SERVER["REQUEST_METHOD"] === "POST" && !hash_equals(token(), input("token"))) {
    http_response_code(403);
    exit("403 - Token tidak valid, muat ulang halaman lalu coba lagi.");
}

// output ditampung dulu supaya modul masih bisa redirect
ob_start();
try {
    if (isset($routes[$key]) && count($segments) <= 3) {
        $db = new Database();
        require $routes[$key];
    } else {
        notFound();
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "<h2>Terjadi kesalahan</h2><p>Pastikan MySQL aktif dan database.sql sudah diimport.</p>";
}
$content = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
