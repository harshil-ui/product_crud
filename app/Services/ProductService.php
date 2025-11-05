<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function getProducts($search = null)
    {
        $items = Product::with('category')
            ->when(
                $search,
                fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
            )
            ->latest()
            ->get();

        $items->each(function ($p) {
            $p->images_count = $p->images()->count();
        });

        return $items;
    }


    public function storeProduct($data)
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create([
                'name'        => $data['name'],
                'slug'        => $data['slug'],
                'category_id' => $data['category_id'],
            ]);

            if (!empty($data['images'])) {
                foreach ($data['images'] as $img) {
                    $path = $img->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $path
                    ]);
                }
            }

            return $product;
        });
    }


    public function updateProduct($product, $data)
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update([
                'name'        => $data['name'],
                'slug'        => $data['slug'],
                'category_id' => $data['category_id'],
            ]);

            if (!empty($data['images'])) {
                foreach ($data['images'] as $img) {
                    $path = $img->store('products', 'public');
                    $product->images()->create(['image_path' => $path]);
                }
            }

            return $product;
        });
    }

    public function deleteProduct($product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }
        return $product->delete();
    }

    public function deleteSingleImage($image)
    {
        dd($image->image_path);
        Storage::disk('public')->delete($image->image_path);
        return $image->delete();
    }
}
