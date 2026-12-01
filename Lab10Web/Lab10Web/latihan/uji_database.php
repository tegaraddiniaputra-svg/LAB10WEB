<?php
require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();
    echo "<h3>Koneksi database berhasil!</h3>";
    $data = $db->getAllBarang();
    echo "<p>Jumlah baris pada tabel <code>data_barang</code>: " . count($data) . "</p>";
    $db->close();
} catch (RuntimeException $e) {
    echo "<h3>Gagal: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</h3>";
}
