<?php

require_once __DIR__ . '/OrderItem.php';

class Order
{
    public $id;
    public $customerId;
    public $items = [];
    public $status; // 0 pending, 1 paid, 2 shipped, 3 cancelled
    public $total;

    public function addItem(OrderItem $item)
    {
        $this->items[] = $item;
    }
}
