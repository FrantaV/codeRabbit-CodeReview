<?php

class Customer
{
    public $id;
    public $name;
    public $email;
    public $type; // 1 = regular, 2 = vip, 3 = wholesale

    public function __construct($id, $name, $email, $type)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->type = $type;
    }

    public function isVip()
    {
        return $this->type == 2;
    }
}
