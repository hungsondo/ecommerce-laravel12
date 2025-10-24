<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'product_variant_id',
        'quantity',
        'cart_id',
    ];

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
