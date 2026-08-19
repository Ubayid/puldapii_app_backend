<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function appendImageUrl(Product $product): Product
    {
        $product->image_url = $product->image
            ? asset('storage/' . ltrim($product->image, '/'))
            : null;

        return $product;
    }

    // GET /api/products?per_page=10
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $products = Product::query()
            ->latest()
            ->paginate($perPage);

        $products->getCollection()->transform(
            fn ($product) => $this->appendImageUrl($product)
        );

        return response()->json([
            'success' => true,
            'message' => 'List product',
            'data' => $products,
        ]);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        $this->appendImageUrl($product);

        return response()->json([
            'success' => true,
            'message' => 'Detail product',
            'data' => $product,
        ]);
    }
}