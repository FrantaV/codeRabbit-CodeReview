<?php

require_once __DIR__ . '/../services/OrderService.php';
require_once __DIR__ . '/../repositories/ProductRepository.php';

class OrderController
{
    private $orderService;
    private $productRepo;

    public function __construct()
    {
        $this->orderService = new OrderService();
        $this->productRepo = new ProductRepository();
    }

    public function placeOrder()
    {
        $data = $_POST;

        $result = $this->orderService->createOrder($data);

        header('Content-Type: application/json');
        echo json_encode($result);
    }

    public function getProduct()
    {
        $id = $_GET['id'];

        $product = $this->productRepo->find($id);

        header('Content-Type: application/json');

        if ($product) {
            echo json_encode($product);
        } else {
            echo json_encode(['error' => 'not found']);
        }
    }

    public function searchProducts()
    {
        $term = $_GET['term'];

        $results = $this->productRepo->search($term);

        echo '<h3>Results for ' . $term . '</h3>';

        echo json_encode($results);
    }
}
