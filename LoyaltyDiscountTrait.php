<?php

trait LoyaltyDiscountTrait
{
    /**
     * Calculates the loyalty discount for a purchase total.
     *
     * @param float $total The purchase total.
     * @return int The discount amount: 50 when the total exceeds 200, or 0 otherwise.
     */
    public function calculateDiscount($total)
    {
        if ($total > 200) {
            return 50;
        }

        return 0;
    }
}
