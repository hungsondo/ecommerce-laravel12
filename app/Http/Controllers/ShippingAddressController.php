<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateShippingAddressRequest;
use App\Http\Requests\UpdateShippingAddressRequest;
use App\Models\ShippingAddress;

class ShippingAddressController extends Controller
{
    public function store(CreateShippingAddressRequest $request)
    {
        $userId = $request->user()->id;
        $address = $request->validated();
        $address['user_id'] = $userId;

        if (!empty($address['is_default'])) {
            ShippingAddress::where('user_id', $userId)
                ->update(['is_default' => false]);
        }

        return ShippingAddress::create($address);
    }

    public function get()
    {
        return ShippingAddress::where('user_id', request()->user()->id)->orderBy('is_default', 'desc')->get();
    }

    public function setAsDefault(int $shippingAddressId)
    {
        ShippingAddress::where('user_id', request()->user()->id)->update(['is_default' => false]);

        return ShippingAddress::where('user_id', request()->user()->id)
            ->where('id', $shippingAddressId)
            ->update(['is_default' => true]);
    }

    public function update(int $shippingAddressId, UpdateShippingAddressRequest $request)
    {
        $request = $request->validated();
        if (!empty($request['is_default'])) {
            ShippingAddress::where('user_id', request()->user()->id)
                ->update(['is_default' => false]);
        }

        return ShippingAddress::where('user_id', request()->user()->id)
            ->where('id', $shippingAddressId)
            ->update($request);
    }

    public function delete(int $shippingAddressId)
    {
        return ShippingAddress::where('user_id', request()->user()->id)
            ->where('id', $shippingAddressId)
            ->delete();
    }
}
