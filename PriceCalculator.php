<?php

require_once __DIR__ . '/../traits/PercentageDiscountTrait.php';
require_once __DIR__ . '/../traits/LoyaltyDiscountTrait.php';

class PriceCalculator
{
    use PercentageDiscountTrait, LoyaltyDiscountTrait {
        PercentageDiscountTrait::calculateDiscount insteadof LoyaltyDiscountTrait;
        LoyaltyDiscountTrait::calculateDiscount as calculateLoyaltyDiscount;
    }

    const TAX_RATE = 0.19;

    public function calculateTotal($items, $customer)
    {
        $sum = 0;

        foreach ($items as $k => $v) {
            $sum = $sum + ($v->price * $v->qty);
        }

        // apply discount based on customer
        $discount = $this->calculateDiscount($sum);

        $afterDiscount = $sum - $discount;
        $tax = $afterDiscount * 0.19;
        $total = $afterDiscount + $tax;

        return round($total, 2);
    }
}
