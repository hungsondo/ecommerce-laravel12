<?php

namespace App\Services;

use App\DTOs\UserDTO;
use App\Http\Resources\CartResource;
use App\Http\Resources\UserResource;
use App\Models\CartContent;
use App\Models\CartItem;
use App\Models\CartVariant;
use App\Repositories\Interfaces\CartRepositoryInterface;
use App\Repositories\CartRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class CartService
{
    protected CartRepository $cartRepository;

    public function __construct(CartRepositoryInterface $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function get()
    {
        $cart = $this->cartRepository->get(auth()->user()->id);

        return new CartResource($cart);
    }

    public function create(array $data)
    {
        DB::beginTransaction();

        try {
            $cart = $this->cartRepository->create(auth()->user()->id);
            $data['cart_id'] = $cart->id;
            CartItem::create($data);

            DB::commit();

            return new CartResource($cart->load('cartItems', 'cartItems.productVariant.product'));
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function update(int $cartItemId, array $data)
    {
        $cartItem = CartItem::find($cartItemId);

        if (!$cartItem)
        {
            return response(['message' => 'Cart item not found'], 404);
        }

        $cartItem->update($data);
    }

    public function delete(array $cartItemIds)
    {
        $myCart = Cart::where('user_id', auth()->user()->id)->first();
        if ($myCart == null)
        {
            return response(['message' => 'Cart not found'], 404);
        }

        return CartItem::where('cart_id', $myCart->id)->whereIn('id', $cartItemIds)->delete();
    }
}
