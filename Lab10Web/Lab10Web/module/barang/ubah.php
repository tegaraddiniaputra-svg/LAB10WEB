<?php
$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$data = $id > 0 ? $db->getBarangById($id) : null;

if (!$data) {
    echo "<div class='card'><p>Data barang tidak tersedia.</p><p><a href='/Lab10Web/barang/index'>Kembali</a></p></div>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
    $nama       = trim($_POST["nama"] ?? "");
    $kategori   = trim($_POST["kategori"] ?? "Komputer");
    $hargaJual  = (int)($_POST["harga_jual"] ?? 0);
    $hargaBeli  = (int)($_POST["harga_beli"] ?? 0);
    $stok       = (int)($_POST["stok"] ?? 0);
    $gambarBaru = null;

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
                $gambarBaru = "gambar/" . $filename;
            }
        }

        if ($db->updateBarang($id, $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambarBaru)) {
            if ($gambarBaru !== null && !empty($data["gambar"])) {
                $fileLama = __DIR__ . "/../../" . ltrim($data["gambar"], "/");
                if (is_file($fileLama)) {
                    @unlink($fileLama);
                }
            }
            header("Location: /Lab10Web/barang/index");
            exit;
        } else {
            $pesan = "Gagal mengubah data barang.";
        }
    }
}

$form = new Form("/Lab10Web/barang/ubah?id=" . $id, "Simpan Perubahan", "multipart/form-data");
$form->addField("id", "ID", "hidden", [], ["value" => $data["id_barang"]]);
$form->addField("nama", "Nama Barang", "text", [], ["value" => $data["nama"], "required" => true]);
$form->addField("kategori", "Kategori", "select", [
    "Komputer"   => "Komputer",
    "Elektronik" => "Elektronik",
    "Hand Phone" => "Hand Phone"
], ["value" => $data["kategori"]]);
$form->addField("harga_jual", "Harga Jual", "number", [], ["value" => $data["harga_jual"], "required" => true]);
$form->addField("harga_beli", "Harga Beli", "number", [], ["value" => $data["harga_beli"], "required" => true]);
$form->addField("stok", "Stok", "number", [], ["value" => $data["stok"], "required" => true]);
$form->addField("file_gambar", "File Gambar (Opsional)", "file");
?>

<div class="card">
    <h2>Ubah Barang</h2>
    <?php if ($pesan !== ""): ?>
        <p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="/Lab10Web/barang/index">&larr; Kembali ke Daftar Barang</a></p>
</div>
