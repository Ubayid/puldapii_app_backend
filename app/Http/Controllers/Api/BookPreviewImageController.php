<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookPreviewImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookPreviewImageController extends Controller
{
    public function store(Request $request, Book $book)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $createdImages = [];

        foreach ($request->file('images') as $index => $image) {
            $imagePath = $image->store('books/previews', 'public');

            $previewImage = BookPreviewImage::create([
                'book_id' => $book->id,
                'image' => $imagePath,
                'title' => null,
                'page_number' => null,
                'sort_order' => $index,
            ]);

            $createdImages[] = $this->formatPreviewImage($previewImage);
        }

        return response()->json([
            'success' => true,
            'message' => 'Preview gambar buku berhasil ditambahkan.',
            'data' => $createdImages,
        ], 201);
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

        return response()->json([
            'success' => true,
            'message' => 'Preview gambar berhasil diperbarui.',
            'data' => $this->formatPreviewImage($bookPreviewImage->fresh()),
        ]);
    }

    public function destroy(BookPreviewImage $bookPreviewImage)
    {
        if ($bookPreviewImage->image && Storage::disk('public')->exists($bookPreviewImage->image)) {
            Storage::disk('public')->delete($bookPreviewImage->image);
        }

        $bookPreviewImage->delete();

        return response()->json([
            'success' => true,
            'message' => 'Preview gambar berhasil dihapus.',
        ]);
    }

    private function formatPreviewImage(BookPreviewImage $previewImage): array
    {
        return [
            'id' => $previewImage->id,
            'book_id' => $previewImage->book_id,
            'title' => $previewImage->title,
            'page_number' => $previewImage->page_number,
            'sort_order' => $previewImage->sort_order,
            'image' => $previewImage->image,
            'image_url' => $this->fileUrl($previewImage->image),
        ];
    }

    private function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return url('/files/' . ltrim($path, '/'));
    }
}