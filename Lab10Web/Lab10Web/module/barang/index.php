<?php
$pesan = "";

if (isset($_GET["hapus"])) {
    $idHapus = (int)$_GET["hapus"];
    if ($idHapus > 0) {
        $dataLama = $db->getBarangById($idHapus);
        if ($db->deleteBarang($idHapus)) {
            if (!empty($dataLama["gambar"])) {
                $fileLama = __DIR__ . "/../../" . ltrim($dataLama["gambar"], "/");
                if (is_file($fileLama)) {
                    @unlink($fileLama);
                }
            }
            $pesan = "Data barang berhasil dihapus.";
        } else {
            $pesan = "Gagal menghapus data barang.";
        }
    }
}

$rows = $db->getAllBarang();
?>

<div class="card">
    <div class="header-row">
        <h2>Data Barang</h2>
        <a class="btn" href="/Lab10Web/barang/tambah">+ Tambah Barang</a>
    </div>

    <?php if ($pesan !== ""): ?>
        <p class="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)): ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td>
                            <?php if (!empty($row["gambar"])): ?>
                                <img src="/Lab10Web/<?= htmlspecialchars(ltrim($row["gambar"], "/"), ENT_QUOTES, "UTF-8") ?>"
                                     alt="<?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?>" width="60">
                            <?php else: ?>
                                <span>-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                        <td>Rp <?= number_format((int)$row["harga_jual"], 0, ",", ".") ?></td>
                        <td>Rp <?= number_format((int)$row["harga_beli"], 0, ",", ".") ?></td>
                        <td><?= (int)$row["stok"] ?></td>
                        <td>
                            <a href="/Lab10Web/barang/ubah?id=<?= (int)$row["id_barang"] ?>">Ubah</a> |
                            <a href="/Lab10Web/barang/index?hapus=<?= (int)$row["id_barang"] ?>"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
