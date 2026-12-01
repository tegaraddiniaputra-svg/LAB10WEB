<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 100000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Harga: Rp " . number_format((int)$this->harga, 0, ",", ".") . "<br>";
    }
}

// Pengujian langsung jika file Mobil.php dibuka di browser
if (basename(__FILE__) === basename($_SERVER["SCRIPT_FILENAME"] ?? "")) {
    $mobilA = new Mobil();
    $mobilB = new Mobil("Hijau", "Toyota", 250000000);

    echo "<h3>Mobil pertama</h3>";
    $mobilA->tampilkanInfo();

    $mobilA->gantiWarna("Merah");
    echo "<h3>Mobil pertama setelah ganti warna</h3>";
    $mobilA->tampilkanInfo();

    echo "<h3>Mobil kedua</h3>";
    $mobilB->tampilkanInfo();
}
