<?php
use PHPUnit\Framework\TestCase;
use ShopCart\Cart\CartService;

class CartServiceTest extends TestCase
{
    public function testAdd()
    {
        $cart = new CartService();
        $cart->add('SKU1', 2);
        $this->assertSame(2, $cart->totals());
    }
}
