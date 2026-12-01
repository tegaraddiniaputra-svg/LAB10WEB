<?php
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
session_start();

$db = new Database();

$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";

$routes = [
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<div class='card'><h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route <code>" . htmlspecialchars($routeKey, ENT_QUOTES, "UTF-8") . "</code> tidak terdaftar pada whitelist router.</p>";
    echo "<p><a class='btn' href='/Lab10Web/barang/index'>Kembali ke Daftar Barang</a></p></div>";
}

include __DIR__ . "/template/footer.php";
$db->close();
