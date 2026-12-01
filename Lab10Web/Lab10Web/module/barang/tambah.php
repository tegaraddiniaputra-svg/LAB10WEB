<?php
$pesan = "";
$nama = "";
$kategori = "Komputer";
$hargaJual = "";
$hargaBeli = "";
$stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    $nama      = trim($_POST["nama"] ?? "");
    $kategori  = trim($_POST["kategori"] ?? "Komputer");
    $hargaJual = (int)($_POST["harga_jual"] ?? 0);
    $hargaBeli = (int)($_POST["harga_beli"] ?? 0);
    $stok      = (int)($_POST["stok"] ?? 0);
    $gambar    = null;

    if ($nama === "") {
        $pesan = "Nama barang wajib diisi.";
    } else {
        if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === UPLOAD_ERR_OK) {
            $dirGambar = __DIR__ . "/../../gambar/";
            if (!is_dir($dirGambar)) {
                mkdir($dirGambar, 0777, true);
            }
            $safeName = preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["file_gambar"]["name"]));
            $filename = time() . "_" . $safeName;
            if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $dirGambar . $filename)) {
                $gambar = "gambar/" . $filename;
            }
        }

        if ($db->insertBarang($nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar)) {
            header("Location: /Lab10Web/barang/index");
            exit;
        } else {
            $pesan = "Gagal menyimpan data barang.";
        }
    }
}

$form = new Form("/Lab10Web/barang/tambah", "Simpan", "multipart/form-data");
$form->addField("nama", "Nama Barang", "text", [], ["value" => $nama, "required" => true]);
$form->addField("kategori", "Kategori", "select", [
    "Komputer"   => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], ["value" => $kategori]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $hargaJual, "required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $hargaBeli, "required" => true]);
$form->addField("stok", "Stok", "number", [], ["value" => $stok, "required" => true]);
$form->addField("file_gambar", "File Gambar", "file");
?>

<div class="card">
    <h2>Tambah Barang</h2>
    <?php if ($pesan !== ""): ?>
        <p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="/Lab10Web/barang/index">&larr; Kembali ke Daftar Barang</a></p>
</div>
