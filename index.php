<?php

require_once __DIR__ . '/controllers/OrderController.php';

$action = $_GET['action'] ?? 'placeOrder';

$controller = new OrderController();

switch ($action) {
    case 'placeOrder':
        $controller->placeOrder();
        break;
    case 'getProduct':
        $controller->getProduct();
        break;
    case 'search':
        $controller->searchProducts();
        break;
    default:
        echo json_encode(['error' => 'Unknown action']);
}
