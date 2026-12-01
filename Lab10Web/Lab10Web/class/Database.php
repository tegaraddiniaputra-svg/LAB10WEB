<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // --- Method CRUD untuk tabel data_barang (Prepared Statement) ---
    public function getAllBarang(): array
    {
        $sql = "SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar
                FROM data_barang
                ORDER BY id_barang DESC";
        $result = $this->conn->query($sql);

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id_barang, nama, kategori, harga_jual, harga_beli, stok, gambar
             FROM data_barang
             WHERE id_barang = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }

    public function insertBarang(
        string $nama,
        string $kategori,
        int $hargaJual,
        int $hargaBeli,
        int $stok,
        ?string $gambar
    ): bool {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssiiis", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function updateBarang(
        int $id,
        string $nama,
        string $kategori,
        int $hargaJual,
        int $hargaBeli,
        int $stok,
        ?string $gambar = null
    ): bool {
        if ($gambar !== null && $gambar !== "") {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang
                 SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ?
                 WHERE id_barang = ?"
            );
            $stmt->bind_param("ssiiisi", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $gambar, $id);
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE data_barang
                 SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?
                 WHERE id_barang = ?"
            );
            $stmt->bind_param("ssiiii", $nama, $kategori, $hargaJual, $hargaBeli, $stok, $id);
        }

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function deleteBarang(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function close(): void
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
