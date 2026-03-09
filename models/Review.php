<?php
require_once __DIR__ . '/../config/database.php';

class Review {
    private $conn;
    private $table = 'reviews';

    public $id;
    public $user_id;
    public $product_id;
    public $komentar;
    public $rating;
    public $sentiment_label;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (user_id, product_id, komentar, rating, sentiment_label) VALUES (:user_id, :product_id, :komentar, :rating, :sentiment_label)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':product_id', $this->product_id);
        $stmt->bindParam(':komentar', $this->komentar);
        $stmt->bindParam(':rating', $this->rating);
        $stmt->bindParam(':sentiment_label', $this->sentiment_label);
        return $stmt->execute();
    }

    public function readByProduct($product_id) {
        $query = "SELECT r.*, u.username FROM " . $this->table . " r JOIN users u ON r.user_id = u.id WHERE r.product_id = :product_id ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();
        return $stmt;
    }

    public function readAll() {
        $query = "SELECT r.*, u.username, p.nama_produk FROM " . $this->table . " r JOIN users u ON r.user_id = u.id JOIN products p ON r.product_id = p.id ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getSentimentCounts() {
        $query = "SELECT sentiment_label, COUNT(*) as jumlah FROM " . $this->table . " GROUP BY sentiment_label";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $results = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $results[$row['sentiment_label']] = $row['jumlah'];
        }
        return $results;
    }
}
?>