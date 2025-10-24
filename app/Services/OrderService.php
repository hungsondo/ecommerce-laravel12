<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $authUserId = auth()->id();
            $address = ShippingAddress::where('user_id', $authUserId)->where('id', $data['shipping_address_id'])->first();

            if ($address == null) {
                return response()->json([
                    'message' => 'Address not found'
                ]);
            }

            $cartId = Cart::where('user_id', $authUserId)->pluck('id')->first();
            if (!$cartId)
            {
                return response()->json([
                    'message' => 'Cart not found'
                ]);
            }
            $cartItems = CartItem::where('cart_id', $cartId)->whereIn('id', $data['cart_items_id'])->with('productVariant')->get();
            $orderItems = [];
            $totalPrice = 0;
            foreach ($cartItems as $cartItem) {
                $orderItems[] = [
                    'product_variant_id' => $cartItem->product_variant_id,
                    'quantity' => $cartItem->quantity,
                ];
                $totalPrice += $cartItem->productVariant->price * $cartItem->quantity;
            }

            // Create order
            $order = Order::create([
               'user_id' => $authUserId,
                'shipping_address_id' => $address->id,
                'total_price' => $totalPrice,
                'status' => OrderStatus::Pending,
                'name' => $address->name,
                'address' => $address->address,
                'city' => $address->city,
                'phone' => $address->phone,
                'postcode' => $address->postcode,
                'country' => $address->country,
            ]);

            foreach ($orderItems as &$orderItem) {
                $orderItem['order_id'] = $order->id;
            }
            OrderItem::insert($orderItems);
            CartItem::where('cart_id', $cartId)->whereIn('id', $data['cart_items_id'])->with('productVariant')->delete();
            DB::commit();

            return $order->load('orderItems.productVariant');
        } catch (\Exception $exception) {
            DB::rollback();
            return response()->json([
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function cancel(int $orderId)
    {
        $order = Order::where('id', $orderId)->where('user_id', auth()->id())->first();
        if (!$order)
        {
            return response()->json([
                'message' => 'Order not found'
            ]);
        }

        if (!in_array($order->status, [OrderStatus::Pending, OrderStatus::Confirmed, OrderStatus::Processing]))
        {
            return response()->json([
                'message' => "Order can not be cancelled when status is " . OrderStatus::from($order->status)->label()
            ]);
        }

        return Order::where('id', $orderId)->where('user_id', auth()->id())->update([
            'status' => OrderStatus::Cancelled,
        ]);
    }

    public function getOrders()
    {
        return Order::where('user_id', auth()->id())->with('orderItems.productVariant')->get();
    }

    public function get($id)
    {
        return Order::where('user_id', auth()->id())->where('id', $id)->with('orderItems.productVariant')->first();
    }
}
