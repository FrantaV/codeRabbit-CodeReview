<?php

trait PercentageDiscountTrait
{
    /**
     * Calculates the discount amount for a purchase total.
     *
     * @param float $total The purchase total.
     * @return float The discount amount based on the applicable percentage tier.
     */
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
