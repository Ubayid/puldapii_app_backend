<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use App\Http\Services\FirebaseNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $status = $request->status;
    $categoryId = $request->book_category_id;
    $perPage = (int) $request->get('per_page', 10);

    if (!in_array($perPage, [10, 25, 50, 100])) {
        $perPage = 10;
    }

    $books = Book::with('category')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%');
            });
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->when($categoryId, function ($query) use ($categoryId) {
            $query->where('book_category_id', $categoryId);
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    $categories = BookCategory::orderBy('name')->get();

    return view('admin.books.index', compact(
        'books',
        'categories',
        'search',
        'status',
        'categoryId',
        'perPage'
    ));
}

    public function create()
    {
        $categories = BookCategory::orderBy('name')->get();

        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request, FirebaseNotificationService $fcm)
    {
        $request->validate([
    'book_category_id' => 'nullable|exists:book_categories,id',
    'title' => 'required|string|max:255',
    'slug' => 'nullable|string|max:255|unique:books,slug',
    'author' => 'nullable|string|max:255',
    'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    'preview_images' => 'nullable|array',
    'preview_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    'total_pages' => 'nullable|integer|min:0',
    'print_cost' => 'nullable|integer|min:0',
    'target_quantity' => 'nullable|integer|min:0',
    'description' => 'nullable|string',
    'benefits' => 'nullable|string',
    'status' => 'required|in:draft,active,inactive',
    'is_featured' => 'nullable|boolean',
    'sort_order' => 'nullable|integer|min:0',
]);

        $coverPath = null;

        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('books/covers', 'public');
        }

        $benefits = $this->formatBenefits($request->benefits);

        $book = Book::create([
    'book_category_id' => $request->book_category_id,
    'title' => $request->title,
    'slug' => $request->slug ?: Str::slug($request->title),
    'author' => $request->author,
    'cover_image' => $coverPath,
    'total_pages' => $request->total_pages ?? 0,
    'print_cost' => $request->print_cost ?? 0,
    'target_quantity' => $request->target_quantity ?? 0,
    'collected_quantity' => 0,
    'description' => $request->description,
    'benefits' => $benefits,
    'status' => $request->status,
    'is_featured' => $request->boolean('is_featured'),
    'sort_order' => $request->sort_order ?? 0,
]);

if ($request->hasFile('preview_images')) {
    foreach ($request->file('preview_images') as $index => $image) {
        $imagePath = $image->store('books/previews', 'public');

        $book->previewImages()->create([
            'image' => $imagePath,
            'title' => null,
            'page_number' => null,
            'sort_order' => $index,
        ]);
    }
}
    
    if ($book->status === 'active') {
    try {
        $fcm->sendToTopic(
            topic: 'tebar_buku',
            title: 'Tebar Buku Terbaru',
            body: $book->title ?: 'Buku baru telah ditambahkan.',
            data: [
                'type' => 'tebar_buku',
                'id' => $book->id,
                'title' => $book->title,
            ]
        );
    } catch (\Throwable $e) {
        Log::error('Gagal mengirim notifikasi buku', [
            'error' => $e->getMessage(),
            'book_id' => $book->id,
        ]);
    }
}

		return redirect()
    		->route('admin.books.show', $book->id)
    		->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'previewImages']);

        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = BookCategory::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'book_category_id' => 'nullable|exists:book_categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:books,slug,' . $book->id,
            'author' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        	'preview_images' => 'nullable|array',
			'preview_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'total_pages' => 'nullable|integer|min:0',
            'print_cost' => 'nullable|integer|min:0',
            'target_quantity' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'benefits' => 'nullable|string',
            'status' => 'required|in:draft,active,inactive',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $coverPath = $book->cover_image;

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $coverPath = $request->file('cover_image')->store('books/covers', 'public');
        }

        $benefits = $this->formatBenefits($request->benefits);

        $book->update([
            'book_category_id' => $request->book_category_id,
            'title' => $request->title,
            'slug' => $request->slug ?: Str::slug($request->title),
            'author' => $request->author,
            'cover_image' => $coverPath,
            'total_pages' => $request->total_pages ?? 0,
            'print_cost' => $request->print_cost ?? 0,
            'target_quantity' => $request->target_quantity ?? 0,
            'description' => $request->description,
            'benefits' => $benefits,
            'status' => $request->status,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $request->sort_order ?? 0,
        ]);
    
    	if ($request->hasFile('preview_images')) {
    $startOrder = $book->previewImages()->max('sort_order') ?? 0;

    foreach ($request->file('preview_images') as $index => $image) {
        $imagePath = $image->store('books/previews', 'public');

        $book->previewImages()->create([
            'image' => $imagePath,
            'title' => null,
            'page_number' => null,
            'sort_order' => $startOrder + $index + 1,
        ]);
    }
}

        return redirect()
    ->route('admin.books.show', $book->id)
    ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        foreach ($book->previewImages as $previewImage) {
            if ($previewImage->image && Storage::disk('public')->exists($previewImage->image)) {
                Storage::disk('public')->delete($previewImage->image);
            }
        }

        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    private function formatBenefits(?string $benefits): array
    {
        if (!$benefits) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $benefits))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->toArray();
    }
}