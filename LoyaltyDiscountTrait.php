<?php

trait LoyaltyDiscountTrait
{
    public function calculateDiscount($total)
    {
        if ($total > 200) {
            return 50;
        }

        return 0;
    }
}
