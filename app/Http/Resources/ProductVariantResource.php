<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'sku' => $this->sku,
            'attribute' => json_decode($this->attributes, true),
            'price' => $this->price,
            'stock' => $this->stock,
            'status' => $this->status,
        ];
    }
}
