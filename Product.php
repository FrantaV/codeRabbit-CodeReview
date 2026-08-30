<?php

class Product
{
    public $id;
    public $name;
    public $price;
    public $stock;

    /**
     * Creates a product with its identifying details, price, and available stock.
     *
     * @param mixed $id The product identifier.
     * @param string $name The product name.
     * @param mixed $price The product price.
     * @param mixed $stock The available stock quantity.
     */
    public function __construct($id, $name, $price, $stock)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
    }
}
