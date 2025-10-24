<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $content = $this->whenLoaded('contents', fn () => $this->contents->firstWhere('locale', $request->get('locale') ?? $this->default_locale));

        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category_name' => $this->whenLoaded('category', function (){
                return $this->category->name;
            }),
            'title' => $content?->title ?? null,
            'short_description' => $content?->short_description ?? null,
            'description' => $content?->description ?? null,
            'default_locale' => $this->default_locale,
            'status' => $this->status,
            'status_name' => $this->status->name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'contents' => ProductContentResource::collection($this->whenLoaded('contents')),
            'variants' => ProductVariantResource::collection($this->whenLoaded('variants')),
        ];

    }
}
