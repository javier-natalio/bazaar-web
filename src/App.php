<?php
namespace ShopCart;

class App
{
    public function run()
    {
        header('Content-Type: application/json');
        echo json_encode(['service' => 'shopcart', 'status' => 'ok']);
    }
}
