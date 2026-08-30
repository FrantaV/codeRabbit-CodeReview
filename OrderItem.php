<?php

class OrderItem
{
    public $productId;
    public $qty;
    public $price;

    /**
     * Initializes an order item with its product identifier, quantity, and price.
     *
     * @param mixed $productId The product identifier.
     * @param mixed $qty The quantity ordered.
     * @param mixed $price The item price.
     */
    public function __construct($productId, $qty, $price)
    {
        $this->productId = $productId;
        $this->qty = $qty;
        $this->price = $price;
    }
}
