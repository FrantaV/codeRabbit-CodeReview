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

        if (isset($data['items'])) {
            if (!is_array($data['items'])) {
                $this->respondWithBadRequest('Invalid product ID');
                return;
            }

            foreach ($data['items'] as $index => $item) {
                if (!is_array($item) || !isset($item['product_id'])) {
                    $this->respondWithBadRequest('Invalid product ID');
                    return;
                }

                $productId = filter_var($item['product_id'], FILTER_VALIDATE_INT);

                if ($productId === false) {
                    $this->respondWithBadRequest('Invalid product ID');
                    return;
                }

                $data['items'][$index]['product_id'] = $productId;
            }
        }

        $result = $this->orderService->createOrder($data);

        header('Content-Type: application/json');
        echo json_encode($result);
    }

    public function getProduct()
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false) {
            $this->respondWithBadRequest('Invalid product ID');
            return;
        }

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
        if (!isset($_GET['term']) || !is_string($_GET['term']) || trim($_GET['term']) === '') {
            $this->respondWithBadRequest('Missing search term');
            return;
        }

        $term = $_GET['term'];

        $results = $this->productRepo->search($term);

        echo '<h3>Results for ' . $term . '</h3>';

        echo json_encode($results);
    }

    private function respondWithBadRequest($message)
    {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => $message]);
    }
}
