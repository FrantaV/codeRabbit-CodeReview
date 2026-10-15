<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';

class ProductRepository
{
    public function find($id)
    {
        $conn = Database::getConnection();

        $query = "SELECT id, name, price, stock FROM products WHERE id = :id";
        $stid = oci_parse($conn, $query);
        oci_bind_by_name($stid, ':id', $id);
        oci_execute($stid);

        $row = oci_fetch_assoc($stid);

        if (!$row) {
            return null;
        }

        return new Product($row['ID'], $row['NAME'], $row['PRICE'], $row['STOCK']);
    }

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
