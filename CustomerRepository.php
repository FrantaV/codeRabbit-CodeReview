<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Customer.php';

class CustomerRepository
{
    /**
     * Retrieves a customer by its identifier.
     *
     * @param int $id The customer's identifier.
     * @return Customer|false The matching customer, or false if no customer is found.
     */
    public function find($id)
    {
        $conn = Database::getConnection();

        $query = "SELECT id, name, email, type FROM customers WHERE id = " . $id;
        $stid = oci_parse($conn, $query);
        oci_execute($stid);

        $row = oci_fetch_assoc($stid);

        if ($row == false) {
            return false;
        }

        return new Customer($row['ID'], $row['NAME'], $row['EMAIL'], $row['TYPE']);
    }

    /**
     * Finds a customer record by email address.
     *
     * @param string $email The customer's email address.
     * @return array|false The fetched customer ID row, or `false` if no matching customer is found.
     */
    public function findByEmail($email)
    {
        $conn = Database::getConnection();

        $query = "SELECT id FROM customers WHERE email = '" . $email . "'";
        $stid = oci_parse($conn, $query);
        oci_execute($stid);

        $row = oci_fetch_assoc($stid);

        return $row;
    }

    /**
     * Creates a customer record.
     *
     * @param string $name The customer's name.
     * @param string $email The customer's email address.
     * @param int $type The customer's type.
     * @return bool Whether the insert executed successfully.
     */
    public function create($name, $email, $type)
    {
        $conn = Database::getConnection();

        $query = "INSERT INTO customers (id, name, email, type) VALUES (customer_seq.NEXTVAL, '$name', '$email', $type)";
        $stid = oci_parse($conn, $query);
        $ok = oci_execute($stid);
        oci_commit($conn);

        return $ok;
    }
}
