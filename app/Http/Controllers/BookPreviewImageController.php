<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookPreviewImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookPreviewImageController extends Controller
{
    public function create(Book $book)
    {
        return view('book_preview_images.create', compact('book'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach ($request->file('images') as $index => $image) {
            $imagePath = $image->store('books/previews', 'public');

            BookPreviewImage::create([
                'book_id' => $book->id,
                'image' => $imagePath,
                'title' => null,
                'page_number' => null,
                'sort_order' => $index,
            ]);
        }

        return redirect()
            ->route('books.show', $book->id)
            ->with('success', 'Preview gambar buku berhasil ditambahkan.');
    }

    public function edit(BookPreviewImage $bookPreviewImage)
    {
        return view('book_preview_images.edit', compact('bookPreviewImage'));
    }

    public function update(Request $request, BookPreviewImage $bookPreviewImage)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'page_number' => 'nullable|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $bookPreviewImage->image;

        if ($request->hasFile('image')) {
            if ($bookPreviewImage->image && Storage::disk('public')->exists($bookPreviewImage->image)) {
                Storage::disk('public')->delete($bookPreviewImage->image);
            }

            $imagePath = $request->file('image')->store('books/previews', 'public');
        }

        $bookPreviewImage->update([
            'title' => $request->title,
            'page_number' => $request->page_number,
            'sort_order' => $request->sort_order ?? 0,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('books.show', $bookPreviewImage->book_id)
            ->with('success', 'Preview gambar berhasil diperbarui.');
    }

    public function destroy(BookPreviewImage $bookPreviewImage)
    {
        $bookId = $bookPreviewImage->book_id;

        if ($bookPreviewImage->image && Storage::disk('public')->exists($bookPreviewImage->image)) {
            Storage::disk('public')->delete($bookPreviewImage->image);
        }

        $bookPreviewImage->delete();

        return redirect()
            ->route('books.show', $bookId)
            ->with('success', 'Preview gambar berhasil dihapus.');
    }
}