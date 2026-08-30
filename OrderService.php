<?php

require_once __DIR__ . '/../repositories/OrderRepository.php';
require_once __DIR__ . '/../repositories/ProductRepository.php';
require_once __DIR__ . '/../repositories/CustomerRepository.php';
require_once __DIR__ . '/PriceCalculator.php';
require_once __DIR__ . '/../traits/LoggerTrait.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/OrderItem.php';

class OrderService
{
    use LoggerTrait;

    private $orderRepo;
    private $productRepo;
    private $customerRepo;
    private $priceCalculator;

    public function __construct()
    {
        $this->orderRepo = new OrderRepository();
        $this->productRepo = new ProductRepository();
        $this->customerRepo = new CustomerRepository();
        $this->priceCalculator = new PriceCalculator();
    }

    /**
     * Creates an order for a customer from valid products and quantities.
     *
     * @param array $data Order input containing `customer_id` and `items`.
     * @return array The order result, including success status, order ID, total, and free-shipping flag, or an error message.
     */
    public function createOrder($data)
    {
        // 1. check basic input
        if (!isset($data['customer_id']) || !isset($data['items'])) {
            return ['success' => false, 'error' => 'Missing data'];
        }

        $c = $this->customerRepo->find($data['customer_id']);

        if ($c == false) {
            return ['success' => false, 'error' => 'Customer not found'];
        }

        // 2. check items and stock
        $items = [];
        $arr = $data['items'];

        if (count($arr) > 50) {
            return ['success' => false, 'error' => 'Too many items'];
        }

        for ($i = 0; $i < count($arr); $i++) {
            $row = $arr[$i];

            $p = $this->productRepo->find($row['product_id']);

            if ($p == null) {
                continue;
            }

            if ($row['qty'] > $p->stock) {
                $row['qty'] = $p->stock;
            }

            if ($row['qty'] <= 0) {
                continue;
            }

            $oi = new OrderItem($p->id, $row['qty'], $p->price);
            $items[] = $oi;
        }

        if (count($items) == 0) {
            return ['success' => false, 'error' => 'No valid items'];
        }

        // 3. build order object
        $o = new Order();
        $o->customerId = $c->id;
        $o->items = $items;
        $o->status = 0;

        // 4. calculate price (tax + discount handled inside calculator)
        $total = $this->priceCalculator->calculateTotal($items, $c);
        $o->total = $total;

        // 5. free shipping flag
        if ($total > 500) {
            $freeShipping = true;
        } else {
            $freeShipping = false;
        }

        // 6. save order
        $orderId = $this->orderRepo->save($o);

        // 7. update stock for each product
        foreach ($items as $it) {
            $this->productRepo->updateStock($it->productId, $it->qty);
        }

        // 8. send confirmation email
        $this->sendConfirmationEmail($c->email, $orderId, $total);

        // 9. write log
        $this->log('Order created: ' . $orderId . ' for customer ' . $c->id);

        // 10. build response
        $result = [];
        $result['success'] = true;
        $result['order_id'] = $orderId;
        $result['total'] = $total;
        $result['free_shipping'] = $freeShipping;

        return $result;
    }

    /**
     * Sends a confirmation email containing the order number and total.
     *
     * @param string $email The recipient's email address.
     * @param int $orderId The confirmed order identifier.
     * @param float $total The order total.
     */
    private function sendConfirmationEmail($email, $orderId, $total)
    {
        $body = 'Thanks for your order #' . $orderId . '. Total: ' . $total;
        mail($email, 'Order confirmation', $body);
    }

    /**
     * Converts an order status code into its descriptive label.
     *
     * @param int $status The order status code.
     * @return string The corresponding status label, or `Unknown` for unrecognized codes.
     */
    public function getOrderStatusLabel($status)
    {
        if ($status == 0) return 'Pending';
        if ($status == 1) return 'Paid';
        if ($status == 2) return 'Shipped';
        if ($status == 3) return 'Cancelled';

        return 'Unknown';
    }
}
