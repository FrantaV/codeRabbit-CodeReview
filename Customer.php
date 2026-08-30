<?php

class Customer
{
    public $id;
    public $name;
    public $email;
    public $type; /**
     * Initializes a customer with the supplied details.
     *
     * @param mixed $id The customer's identifier.
     * @param string $name The customer's name.
     * @param string $email The customer's email address.
     * @param int $type The customer type: 1 for regular, 2 for VIP, or 3 for wholesale.
     */

    public function __construct($id, $name, $email, $type)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->type = $type;
    }

    /**
     * Determines whether the customer is a VIP.
     *
     * @return bool `true` if the customer type is VIP, `false` otherwise.
     */
    public function isVip()
    {
        return $this->type == 2;
    }
}
