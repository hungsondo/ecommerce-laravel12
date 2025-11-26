<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Services\OrderService;
use App\Services\StripeService;

class OrderController extends Controller
{
    protected $orderService;
    protected $stripeService;

    public function __construct(OrderService $orderService, StripeService $stripeService)
    {
        $this->orderService = $orderService;
        $this->stripeService = $stripeService;
    }

    public function store(CreateOrderRequest $request)
    {
        return $this->orderService->create($request->validated());
    }

    public function cancel(int $orderId)
    {
        return $this->orderService->cancel($orderId);
    }

    public function index()
    {
        return $this->orderService->getOrders();
    }

    public function get($id)
    {
        return $this->orderService->get($id);
    }

    public function test()
    {
        return $this->stripeService->balance();
    }
}
