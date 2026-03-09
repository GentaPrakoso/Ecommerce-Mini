<?php
session_start();
require_once __DIR__ . '/../models/Review.php';

class ReviewController {
    public function create() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce-sentiment/index.php?action=login");
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $review = new Review();
            $review->user_id = $_SESSION['user_id'];
            $review->product_id = $_POST['product_id'];
            $review->komentar = $_POST['komentar'];
            $review->rating = $_POST['rating'];

            // Panggil API Python untuk analisis sentimen
            $sentiment = $this->analyzeSentiment($review->komentar);
            $review->sentiment_label = $sentiment;

            if ($review->create()) {
                header("Location: /ecommerce-sentiment/index.php?action=product_detail&id=" . $review->product_id);
            } else {
                echo "Gagal menyimpan ulasan.";
            }
        }
    }

    private function analyzeSentiment($text) {
        // Panggil Flask API
        $url = "http://localhost:5000/predict";
        $data = json_encode(['text' => $text]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $result = json_decode($response, true);
            return $result['sentiment'] ?? 'netral';
        }
        return 'netral'; // default jika gagal
    }
}
?>