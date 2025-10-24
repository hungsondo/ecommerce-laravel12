<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'shipping_address_id',
        'status',
        'total_price',
        'name',
        'phone',
        'address',
        'city',
        'postcode',
        'country',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
