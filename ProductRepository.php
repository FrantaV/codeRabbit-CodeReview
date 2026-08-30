<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';

class ProductRepository
{
    /**
     * Finds a product by its identifier.
     *
     * @param mixed $id The product identifier.
     * @return Product|null The matching product, or null if no product exists.
     */
    public function find($id)
    {
        $conn = Database::getConnection();

        $query = "SELECT id, name, price, stock FROM products WHERE id = " . $id;
        $stid = oci_parse($conn, $query);
        oci_execute($stid);

        $row = oci_fetch_assoc($stid);

        if (!$row) {
            return null;
        }

        return new Product($row['ID'], $row['NAME'], $row['PRICE'], $row['STOCK']);
    }

    /**
     * Finds products whose names contain the specified search term.
     *
     * @param string $term Text to search for within product names.
     * @return Product[] Matching products.
     */
    public function search($term)
    {
        $conn = Database::getConnection();

        $query = "SELECT id, name, price, stock FROM products WHERE name LIKE '%" . $term . "%'";
        $stid = oci_parse($conn, $query);
        oci_execute($stid);

        $list = [];

        while ($r = oci_fetch_assoc($stid)) {
            $p = new Product($r['ID'], $r['NAME'], $r['PRICE'], $r['STOCK']);
            $list[] = $p;
        }

        return $list;
    }

    /**
     * Decreases a product's stock by the specified quantity.
     *
     * @param mixed $id The product identifier.
     * @param mixed $qty The quantity to subtract from stock.
     * @return true Always returns `true` after committing the update.
     */
    public function updateStock($id, $qty)
    {
        $conn = Database::getConnection();

        $query = "UPDATE products SET stock = stock - " . $qty . " WHERE id = " . $id;
        $stid = oci_parse($conn, $query);
        oci_execute($stid);
        oci_commit($conn);

        return true;
    }
}
