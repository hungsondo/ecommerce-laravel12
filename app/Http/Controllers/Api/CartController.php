<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCartRequest;
use App\Http\Requests\DeleteCartItemsRequest;
use App\Http\Requests\UpdateCartItemsRequest;
use App\Services\CartService;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function get()
    {
        return $this->cartService->get();
    }

    public function store(CreateCartRequest $request)
    {
        return $this->cartService->create($request->validated());
    }

    public function destroy(DeleteCartItemsRequest $request)
    {
        return $this->cartService->delete($request->validated()['cart_item_ids']);
    }

    public function update(int $id, UpdateCartItemsRequest $request)
    {
        return $this->cartService->update($id, $request->validated());
    }
}
