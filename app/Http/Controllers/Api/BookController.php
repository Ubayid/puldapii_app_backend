<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $categoryId = $request->book_category_id;
        $categorySlug = $request->category_slug;
        $isFeatured = $request->is_featured;
        $perPage = (int) $request->get('per_page', 10);

        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $books = Book::with('category')
            ->where('status', 'active')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('author', 'like', '%' . $search . '%');
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('book_category_id', $categoryId);
            })
            ->when($categorySlug, function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->when($request->has('is_featured'), function ($query) use ($isFeatured) {
                $query->where(
                    'is_featured',
                    filter_var($isFeatured, FILTER_VALIDATE_BOOLEAN)
                );
            })
            ->orderBy('sort_order')
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diambil.',
            'data' => $books->getCollection()
                ->map(fn ($book) => $this->formatBook($book))
                ->values(),
            'meta' => [
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
            ],
        ]);
    }

    public function featured()
    {
        $books = Book::with('category')
            ->where('status', 'active')
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->latest()
            ->take(10)
            ->get()
            ->map(fn ($book) => $this->formatBook($book))
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Buku unggulan berhasil diambil.',
            'data' => $books,
        ]);
    }

    public function show(string $book)
    {
        $book = Book::with(['category', 'previewImages'])
            ->where('status', 'active')
            ->where(function ($query) use ($book) {
                $query->where('id', $book)
                    ->orWhere('slug', $book);
            })
            ->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail buku berhasil diambil.',
            'data' => $this->formatBook($book, true),
        ]);
    }

    private function formatBook(Book $book, bool $detail = false): array
    {
        $data = [
            'id' => $book->id,
            'book_category_id' => $book->book_category_id,
            'category' => $book->category ? [
                'id' => $book->category->id,
                'name' => $book->category->name,
                'slug' => $book->category->slug,
            ] : null,

            'title' => $book->title,
            'slug' => $book->slug,
            'author' => $book->author,

            'cover_image' => $book->cover_image,

            // Dari accessor getCoverImageUrlAttribute() di model Book
            'cover_url' => $book->cover_image_url,
            'cover_image_url' => $book->cover_image_url,

            'total_pages' => $book->total_pages,
            'print_cost' => $book->print_cost,
            'target_quantity' => $book->target_quantity,
            'collected_quantity' => $book->collected_quantity,

            // Dari accessor getProgressAttribute() di model Book
            'progress' => $book->progress,
            'progress_percent' => $book->progress,

            'status' => $book->status,
            'is_featured' => $book->is_featured,
            'sort_order' => $book->sort_order,
        ];

        if ($detail) {
            $data['description'] = $book->description;

            // Karena di model sudah cast benefits => array
            $data['benefits'] = $book->benefits ?? [];

            // Mengikuti relasi previewImages() di model Book
            $data['preview_images'] = $book->previewImages
                ->map(function ($preview) {
                    return [
                        'id' => $preview->id,
                        'title' => $preview->title,
                        'page_number' => $preview->page_number,
                        'sort_order' => $preview->sort_order,
                        'image' => $preview->image,
                        'image_url' => $preview->image
                            ? url('/files/' . ltrim($preview->image, '/'))
                            : null,
                    ];
                })
                ->values();
        }

        return $data;
    }
}