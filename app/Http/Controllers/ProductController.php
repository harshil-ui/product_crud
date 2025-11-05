<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $products = $this->service->getProducts($request->search);
            return response()->json($products);
        }

        $categories = Category::orderBy('name')->get();
        return view('product.index', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $this->service->storeProduct($request->validated() + ['images' => $request->file('images')]);
        return response()->json(['status' => 'success']);
    }

    public function edit(Product $product)
    {
        $product->load('images');

        return response()->json($product);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {   
        // dd($request->all());
        $this->service->updateProduct($product, $request->validated() + ['images' => $request->file('images')]);
        return response()->json(['status' => 'success']);
    }

    public function destroy(Product $product)
    {
        $this->service->deleteProduct($product);
        return response()->json(['status' => 'success']);
    }

    public function deleteImage(ProductImage $image)
    {
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return response()->json(['status' => 'success']);
    }
}
