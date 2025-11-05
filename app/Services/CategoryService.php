<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryService
{
    public function storeCategory($data)
    {
        $path = null;
        if (!empty($data['image'])) {
            $path = $data['image']->store('categories', 'public');
        }

        return Category::create([
            'name'  => $data['name'],
            'slug'  => $data['slug'],
            'image' => $path,
        ]);
    }

    public function updateCategory(Category $category, $data)
    {
        $updateData = [
            'name' => $data['name'],
            'slug' => $data['slug'],
        ];

        if (!empty($data['image'])) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $updateData['image'] = $data['image']->store('categories', 'public');
        }

        return $category->update($updateData);
    }

    public function deleteCategory(Category $category)
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        return $category->delete();
    }
}
