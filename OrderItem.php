<?php

class OrderItem
{
    public $productId;
    public $qty;
    public $price;

    public function __construct($productId, $qty, $price)
    {
        $this->productId = $productId;
        $this->qty = $qty;
        $this->price = $price;
    }
}
