<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br><hr>";
    }
}

if (basename(__FILE__) === basename($_SERVER["SCRIPT_FILENAME"] ?? "")) {
    $mhs1 = new Mahasiswa("312510031", "Tegar Addinia Putra", "Teknik Informatika");
    $mhs2 = new Mahasiswa("312510032", "Siti Rahmawati", "Sistem Informasi");
    $mhs3 = new Mahasiswa("312510033", "Budi Santoso", "Teknik Informatika");

    echo "<h3>Data Mahasiswa Awal</h3>";
    $mhs1->tampilkanData();
    $mhs2->tampilkanData();
    $mhs3->tampilkanData();

    $mhs1->ubahProgramStudi("Teknologi Informasi");

    echo "<h3>Setelah mhs1 Ubah Program Studi (Independen)</h3>";
    $mhs1->tampilkanData();
    $mhs2->tampilkanData();
    $mhs3->tampilkanData();
}
