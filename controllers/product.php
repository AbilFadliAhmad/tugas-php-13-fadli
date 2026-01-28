<?php
class ProductController {
    public function index() {
        // Memanggil Model Produk
        require_once 'models/productModel.php';
        $model = new ProductModel();
        $data['produk'] = $model->getAllProduk();

        // Panggil View Utama
        include 'views/layout/product.php';
    }
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'models/productModel.php';
            $model = new ProductModel();
            
            // Mengirim data POST ke model
            $success = $model->insertProduk($_POST);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => $success]);
            exit;
        }
    }

    public function edit() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'models/productModel.php';
            $model = new ProductModel();
            
            $success = $model->updateProduk($_POST);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => $success]);
            exit;
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            require_once 'models/productModel.php';
            $model = new ProductModel();
            
            // Pastikan ID tersedia
            $id = isset($_POST['id']) ? $_POST['id'] : null;
            $success = $model->deleteProduk($id);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => $success]);
            exit;
        }
    }
}