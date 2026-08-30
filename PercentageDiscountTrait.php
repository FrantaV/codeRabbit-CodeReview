<?php

trait PercentageDiscountTrait
{
    public function calculateDiscount($total)
    {
        if ($total > 1000) {
            $d = 0.10;
        } elseif ($total > 500) {
            $d = 0.05;
        } else {
            $d = 0;
        }

        return $total * $d;
    }
}
