<?php

namespace Services\Order;

use Enums\CouponCodeEnum;
use Enums\CountryEnum;
use Factories\Customer\CustomerDiscountFactory;
use InvalidArgumentException;
use Models\Customer;

class OrderPrices
{
     const GIFT_WRAP_PRICE = 25;

     private OrderShippingPrice $orderShippingPrice;

     public function __construct(?OrderShippingPrice $orderShippingPrice = null)
     {
          $this->orderShippingPrice = $orderShippingPrice ?? new OrderShippingPrice();
     }

     public function calculateTotal(Customer $customer, array $items ,  ?string $couponCode, bool $express , bool $giftWrap): array
     {
          $total = 0;

          $items_price = $this->calculateItemsPrice($items);
  
          $discount = $this->calculateDiscount($customer,$items_price, $couponCode);

          $price_after_discount = $items_price - $discount;
    
          $shipping = $this->orderShippingPrice->calculateShippingPrice(
               $customer,
               $express,
               $items,
               $price_after_discount
          );
  
          $subtotal = $shipping + $price_after_discount;
  
          $tax = $this->calculateTaxPrice($customer , $subtotal);
          
          $giftWrapPrice = $this->calculateGiftWrapPrice($giftWrap);
    
          $total += $subtotal + $tax + $giftWrapPrice;
          $total = round($total * 100) / 100;

          return [
               'discount' => $discount,
               'items_price' => $items_price,
               'price_after_discount' => $price_after_discount,
               'shipping' => $shipping,
               'subtotal' => $subtotal,
               'tax' => $tax,
               'gift_wrap_price' => $giftWrapPrice,
               'total' => $total,
          ];

     }

     private function calculateTaxPrice(Customer $customer, float $subtotal){
        $tax = 0;
        $tax = $subtotal * CountryEnum::getTax($customer->country);
        return $tax;
    
    }

    private function calculateDiscount(Customer $customer, float $items_price, ?string $couponCode): float
    {
        $discount = 0;

        $amount = $items_price;     
       
        $discount = CustomerDiscountFactory::make($customer->type)->calculateDiscount($amount , $customer);

        $discount = $this->applyCouponCode($customer, $amount, $couponCode, $discount);

        return $discount;
    }

    private function applyCouponCode(Customer $customer, float $total, ?string $couponCode, float $discount): float
    {
        $coupon = $couponCode === null ? null : CouponCodeEnum::tryFrom($couponCode);

        if(!$coupon) throw new InvalidArgumentException('Coupon is not valid');

        return $coupon->calculateDiscountAfterCoupon($customer, $total, $discount);
    }

    private function calculateItemsPrice(array $items): float
    {
        $items_price = 0;

        foreach ($items as $i) {
            $items_price += ($i->price * $i->qty);
        }

        return $items_price;
    }

    private function calculateGiftWrapPrice(bool $giftWrap): float
    {
        return $giftWrap ? static ::GIFT_WRAP_PRICE : 0;
    }

}