<?php

namespace App\Http\Controllers;

use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class BookCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $perPage = (int) $request->get('per_page', 10);

        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $categories = BookCategory::withCount('books')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.book_categories.index', compact(
            'categories',
            'search',
            'perPage'
        ));
    }

    public function sync()
    {
        Artisan::call('book-categories:sync-wp');

        return redirect()
            ->route('admin.book-categories.index')
            ->with('success', 'Kategori buku berhasil disinkronkan dari WordPress.');
    }
}