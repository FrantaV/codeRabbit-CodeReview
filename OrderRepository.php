<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Order.php';

class OrderRepository
{
    /**
     * Saves an order and its items to the database.
     *
     * @param Order $order The order to persist.
     * @return mixed The generated order ID.
     */
    public function save(Order $order)
    {
        $conn = Database::getConnection();

        $query = "INSERT INTO orders (id, customer_id, status, total) VALUES (order_seq.NEXTVAL, :cid, :st, :tot)";
        $stid = oci_parse($conn, $query);

        oci_bind_by_name($stid, ':cid', $order->customerId);
        oci_bind_by_name($stid, ':st', $order->status);
        oci_bind_by_name($stid, ':tot', $order->total);

        oci_execute($stid, OCI_NO_AUTO_COMMIT);

        $idQuery = "SELECT order_seq.CURRVAL AS id FROM dual";
        $idStid = oci_parse($conn, $idQuery);
        oci_execute($idStid);
        $row = oci_fetch_assoc($idStid);
        $orderId = $row['ID'];

        for ($i = 0; $i < count($order->items); $i++) {
            $it = $order->items[$i];

            $itemQuery = "INSERT INTO order_items (id, order_id, product_id, qty, price) VALUES (order_item_seq.NEXTVAL, "
                . $orderId . ", " . $it->productId . ", " . $it->qty . ", " . $it->price . ")";
            $itemStid = oci_parse($conn, $itemQuery);
            oci_execute($itemStid, OCI_NO_AUTO_COMMIT);
        }

        oci_commit($conn);

        return $orderId;
    }
}
