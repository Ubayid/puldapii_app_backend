<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookCategory;

class BookCategoryController extends Controller
{
    public function index()
    {
        $categories = BookCategory::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'wordpress_category_id' => $category->wordpress_category_id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'status' => $category->status,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Kategori buku berhasil diambil.',
            'data' => $categories,
        ]);
    }
}