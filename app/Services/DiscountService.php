<?php

namespace App\Services;

class DiscountService
{
    public function applyDiscount($order, $discountCode)
    {
        // حساب قيمة الخصم بناءً على النوع
        $discount = $discountCode->type === 'percentage'
                    ? ($order->total * $discountCode->value / 100)
                    : $discountCode->value;

        // الحد الأقصى للخصم 50% من إجمالي الطلب
        $maxDiscount = $order->total * 0.5;
        $discount = min($discount, $maxDiscount);

        return $order->total - $discount;
    }
}
