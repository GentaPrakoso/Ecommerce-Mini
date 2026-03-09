<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ProductController
{
    public function index()
    {
        $product = new Product();
        $stmt = $product->read();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include __DIR__ . '/../pages/shop.php';
    }

    public function detail($id)
    {
        $product = new Product();
        $product->id = $id;
        $data = $product->readOne();
        include __DIR__ . '/../pages/product_detail.php';
    }

    // Admin: create
    public function create()
    {
        if ($_SESSION['role'] != 'admin') {
            header("Location: /ecommerce-sentiment/index.php");
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product = new Product();
            $product->nama_produk = $_POST['nama_produk'];
            $product->deskripsi = $_POST['deskripsi'];
            $product->harga = $_POST['harga'];
            $product->stok = $_POST['stok'];
            $product->kategori_id = $_POST['kategori_id'];

            // Upload gambar
            $target_dir = __DIR__ . "/../assets/images/";
            $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
            $product->gambar = $_FILES["gambar"]["name"];

            if ($product->create()) {
                header("Location: /ecommerce-sentiment/admin/products.php");
            } else {
                echo "Gagal menambah produk.";
            }
        } else {
            $category = new Category();
            $categories = $category->read()->fetchAll(PDO::FETCH_ASSOC);
            include __DIR__ . '/../admin/product_form.php';
        }
    }

    public function edit($id)
    {
        if ($_SESSION['role'] != 'admin') {
            header("Location: /ecommerce-sentiment/index.php");
        }
        $product = new Product();
        $product->id = $id;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product->nama_produk = $_POST['nama_produk'];
            $product->deskripsi = $_POST['deskripsi'];
            $product->harga = $_POST['harga'];
            $product->stok = $_POST['stok'];
            $product->kategori_id = $_POST['kategori_id'];

            if (!empty($_FILES["gambar"]["name"])) {
                $target_dir = __DIR__ . "/../assets/images/";
                $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
                move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
                $product->gambar = $_FILES["gambar"]["name"];
            } else {
                $old = $product->readOne();
                $product->gambar = $old['gambar'];
            }

            if ($product->update()) {
                header("Location: /ecommerce-sentiment/admin/products.php");
            } else {
                echo "Gagal mengupdate produk.";
            }
        } else {
            $data = $product->readOne();
            $category = new Category();
            $categories = $category->read()->fetchAll(PDO::FETCH_ASSOC);
            include __DIR__ . '/../admin/product_form.php';
        }
    }

    public function delete($id)
    {
        if ($_SESSION['role'] != 'admin') {
            header("Location: /ecommerce-sentiment/index.php");
        }
        $product = new Product();
        $product->id = $id;
        if ($product->delete()) {
            header("Location: /ecommerce-sentiment/admin/products.php");
        } else {
            echo "Gagal menghapus.";
        }
    }
}
