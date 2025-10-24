<?php

namespace App\Repositories;

use App\Http\Resources\ProductResource;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Repositories\Interfaces\CartRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class CartRepository implements CartRepositoryInterface
{
    public function create(int $userId)
    {
        $cart = Cart::where('user_id', $userId)->first();
        if ($cart != null) {
            return $cart;
        }

        return Cart::create(['user_id' => $userId]);
    }

    public function get(int $userId)
    {
        $cart = Cart::where('user_id', $userId)->with('cartItems', 'cartItems.productVariant.product')->first();
        if ($cart != null) {
            return $cart;
        }

        return new Cart();
    }
}
