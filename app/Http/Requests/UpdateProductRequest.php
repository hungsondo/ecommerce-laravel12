<?php

namespace App\Http\Requests;

use App\Enums\ProductStatus;
use App\Enums\ProductVariantStatus;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->product);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "category_id" => "required|int|exists:App\Models\Category,id",
            "default_locale" => "string",
            "status" => ['required', Rule::enum(ProductStatus::class)],
            "contents" => "required|array|min:1",
            "contents.*.locale" => "required|string|max:10",
            "contents.*.title" => "required|string|max:50",
            "contents.*.short_description" => "required|string|max:100",
            "contents.*.description" => "required|string",
            "variants" => "required|array|min:1",
            "variants.*.sku" => "required|string|exists:App\Models\ProductVariant,sku",
            "variants.*.attributes" => "required|json",
            "variants.*.price" => "required|decimal:0,2",
            "variants.*.stock" => "required|int",
            "variants.*.status" => ['required', Rule::enum(ProductVariantStatus::class)],
        ];
    }
}
