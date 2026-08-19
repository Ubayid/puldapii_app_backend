<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Menampilkan daftar berita dengan pagination dan filter.
     *
     * Query:
     * q         = pencarian judul/deskripsi
     * category  = Berita atau Info
     * page      = halaman
     * per_page  = jumlah data per halaman
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => [
                'nullable',
                'string',
                'max:255',
            ],

            'category' => [
                'nullable',
                'string',
                'in:Berita,Info',
            ],

            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'per_page' => [
                'nullable',
                'integer',
                'in:10,25,50,100',
            ],
        ], [
            'q.string' => 'Pencarian harus berupa teks.',
            'q.max' => 'Pencarian maksimal 255 karakter.',

            'category.in' => 'Kategori harus Berita atau Info.',

            'page.integer' => 'Halaman harus berupa angka.',
            'page.min' => 'Halaman minimal 1.',

            'per_page.integer' => 'Jumlah data harus berupa angka.',
            'per_page.in' => 'Jumlah data harus 10, 25, 50, atau 100.',
        ]);

        $q = trim($validated['q'] ?? '');
        $category = $validated['category'] ?? null;
        $perPage = (int) ($validated['per_page'] ?? 10);

        $news = News::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery
                        ->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'Daftar berita berhasil diambil.',

            'data' => NewsResource::collection(
                $news->getCollection()
            )->resolve($request),

            'pagination' => [
                'current_page' => $news->currentPage(),
                'last_page' => $news->lastPage(),
                'per_page' => $news->perPage(),
                'total' => $news->total(),
                'from' => $news->firstItem(),
                'to' => $news->lastItem(),

                'has_more_pages' => $news->hasMorePages(),

                'next_page_url' => $news->nextPageUrl(),
                'previous_page_url' => $news->previousPageUrl(),
            ],

            'filters' => [
                'q' => $q,
                'category' => $category,
            ],
        ]);
    }

    /**
     * Menampilkan detail satu berita.
     */
    public function show(Request $request, News $news)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail berita berhasil diambil.',

            'data' => (new NewsResource($news))
                ->resolve($request),
        ]);
    }
}