<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $q = trim($request->search ?? '');
            return response()->json(
                Category::when($q, fn($w) => $w->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%"))
                    ->latest()->get()
            );
        }
        return view('category.index');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->service->storeCategory($request->validated());
        return response()->json(['status' => 'success']);
    }

    public function edit(Category $category)
    {
        return response()->json($category);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->service->updateCategory($category, $request->validated());
        return response()->json(['status' => 'success']);
    }

    public function destroy(Category $category)
    {
        $this->service->deleteCategory($category);
        return response()->json(['status' => 'success']);
    }
}
