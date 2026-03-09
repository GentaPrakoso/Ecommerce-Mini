<?php
require_once __DIR__ . '/../config/database.php';

class Product
{
    private $conn;
    private $table = 'products';

    public $id;
    public $nama_produk;
    public $deskripsi;
    public $harga;
    public $stok;
    public $gambar;
    public $kategori_id;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function read()
    {
        $query = "SELECT p.*, c.nama_kategori FROM " . $this->table . " p LEFT JOIN categories c ON p.kategori_id = c.id ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne()
    {
        $query = "SELECT p.*, c.nama_kategori FROM " . $this->table . " p LEFT JOIN categories c ON p.kategori_id = c.id WHERE p.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create()
    {
        $query = "INSERT INTO " . $this->table . " (nama_produk, deskripsi, harga, stok, gambar, kategori_id) VALUES (:nama_produk, :deskripsi, :harga, :stok, :gambar, :kategori_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama_produk', $this->nama_produk);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        $stmt->bindParam(':harga', $this->harga);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':gambar', $this->gambar);
        $stmt->bindParam(':kategori_id', $this->kategori_id);
        return $stmt->execute();
    }

    public function update()
    {
        $query = "UPDATE " . $this->table . " SET nama_produk = :nama_produk, deskripsi = :deskripsi, harga = :harga, stok = :stok, gambar = :gambar, kategori_id = :kategori_id WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama_produk', $this->nama_produk);
        $stmt->bindParam(':deskripsi', $this->deskripsi);
        $stmt->bindParam(':harga', $this->harga);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':gambar', $this->gambar);
        $stmt->bindParam(':kategori_id', $this->kategori_id);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function delete()
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function getTotal()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
