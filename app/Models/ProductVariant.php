<?php

namespace App\Models;

use App\Enums\ProductVariantStatus;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $casts = [
        'status' => ProductVariantStatus::class,
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
