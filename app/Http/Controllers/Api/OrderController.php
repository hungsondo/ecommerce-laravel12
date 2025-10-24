<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Services\OrderService;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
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
}
