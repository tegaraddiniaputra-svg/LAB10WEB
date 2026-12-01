<?php
require_once __DIR__ . '/../class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], ["value" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu"   => "Hindu",
    "Budha"   => "Budha"
], ["value" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Bekasi, Jawa Barat"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Form Dinamis (OOP)</title>
</head>
<body>
    <h2>Form Input Mahasiswa (Latihan 2)</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <h3>Hasil Input POST (Escaped HTML)</h3>
        <ul>
            <li>Nama: <?= htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Email: <?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Tanggal Lahir: <?= htmlspecialchars($_POST["tgl_lahir"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Jenis Kelamin: <?= htmlspecialchars($_POST["jenis_kelamin"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Agama: <?= htmlspecialchars($_POST["agama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Hobi: <?= htmlspecialchars(implode(", ", $_POST["hobi"] ?? []), ENT_QUOTES, "UTF-8") ?></li>
            <li>Alamat: <?= htmlspecialchars($_POST["alamat"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>
