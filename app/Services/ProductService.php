<?php

namespace App\Services;

use App\DTOs\UserDTO;
use App\Http\Resources\ProductResource;
use App\Http\Resources\UserResource;
use App\Models\ProductContent;
use App\Models\ProductVariant;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class ProductService
{
    protected ProductRepository $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAll()
    {
        return ProductResource::collection($this->productRepository->all());
    }

    public function get($id)
    {
        return $this->productRepository->find($id);
    }

    public function create(array $data)
    {
        DB::beginTransaction();

        try {
            $product = $this->productRepository->create($data);
            $contents = $data['contents'];
            foreach ($contents as &$content) {
                $content['product_id'] = $product->id;
            }
            $productContents = ProductContent::upsert($contents, uniqueBy: ['product_id', 'locale'], update: ['title', 'short_description', 'description']);

            $variants = $data['variants'];
            foreach ($variants as &$variant) {
                $variant['product_id'] = $product->id;
                $variant['sku'] = $this->generateSku($variant['product_id'], json_decode($variant['attributes'], true));
            }

            $productVariants = ProductVariant::upsert($variants, uniqueBy: ['sku'], update: ['attributes', 'stock', 'price', 'status']);

            $product->load(['variants', 'contents']);
            DB::commit();

            return new ProductResource($product);
        } catch (\Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    public function update($product, array $data)
    {
        DB::beginTransaction();
        try {
            $product = $this->productRepository->update($product, $data);
            $contents = $data['contents'];
            foreach ($contents as &$content) {
                $content['product_id'] = $product->id;
            }
            ProductContent::upsert($contents, uniqueBy: ['product_id', 'locale'], update: ['title', 'short_description', 'description']);

            $variants = $data['variants'];
            foreach ($variants as &$variant) {
                $variant['product_id'] = $product->id;
            }
            ProductVariant::upsert($variants, uniqueBy: ['sku'], update: ['attributes', 'stock', 'price', 'status']);
            $product->load(['variants', 'contents']);
            DB::commit();

            return new ProductResource($product);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $exception->getMessage();
        }
    }

    public function delete($product)
    {
        return $this->productRepository->delete($product);
    }


    public function generateSku(int $productId, array $attributes): string
    {
        ksort($attributes);

        $parts = array_map(function ($value) {
            return strtoupper(str_replace(' ', '', $value));
        }, $attributes);

        return strtoupper($productId . '-' . implode('-', $parts));
    }
}
