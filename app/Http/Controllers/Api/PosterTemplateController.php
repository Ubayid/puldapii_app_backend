<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PosterCategory;
use App\Models\PosterTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PosterTemplateController extends Controller
{
    public function index(Request $request)
    {
        $query = PosterTemplate::query()
            ->with('categories');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'published');
        }

        if ($request->filled('poster_category_id')) {
            $query->whereHas('categories', function ($categoryQuery) use ($request) {
                $categoryQuery->where('poster_categories.id', $request->poster_category_id);
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'banner') {
                $query->where('is_banner', true)
                    ->orderBy('banner_order');
            }

            if ($request->type === 'featured') {
                $query->where('is_featured', true);
            }
        }

        $perPage = (int) $request->get('per_page', 10);

        $templates = $query
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data template poster berhasil diambil.',
            'data' => collect($templates->items())
    ->map(fn ($template) => $this->formatPosterTemplate($template))
    ->values(),
            'meta' => [
                'current_page' => $templates->currentPage(),
                'last_page' => $templates->lastPage(),
                'per_page' => $templates->perPage(),
                'total' => $templates->total(),
            ],
        ]);
    }

    public function show(PosterTemplate $posterTemplate)
    {
        $posterTemplate->load('categories');

        if ($posterTemplate->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Template poster tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail template poster berhasil diambil.',
            'data' => $this->formatPosterTemplate($posterTemplate),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:poster_categories,id',
            'is_banner' => 'nullable|boolean',
            'banner_order' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|string|in:published,draft,hidden',
        ]);

        $imagePath = $this->uploadPosterImage(
            $request->file('image'),
            $validated['title']
        );

        $template = PosterTemplate::create([
            'title' => $validated['title'],
            'image_url' => Storage::url($imagePath),
            'is_banner' => $request->boolean('is_banner'),
            'banner_order' => $validated['banner_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
        ]);

        $template->categories()->sync($validated['category_ids'] ?? []);

        $template->load('categories');

        return response()->json([
            'success' => true,
            'message' => 'Template poster berhasil ditambahkan.',
            'data' => $this->formatPosterTemplate($template),
        ], 201);
    }

    public function update(Request $request, PosterTemplate $posterTemplate)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:poster_categories,id',
            'is_banner' => 'nullable|boolean',
            'banner_order' => 'nullable|integer|min:0',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|string|in:published,draft,hidden',
        ]);

        $data = [
            'title' => $validated['title'],
            'is_banner' => $request->boolean('is_banner'),
            'banner_order' => $validated['banner_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            $this->deletePosterImage($posterTemplate->image_url);

            $imagePath = $this->uploadPosterImage(
                $request->file('image'),
                $validated['title']
            );

            $data['image_url'] = Storage::url($imagePath);
        }

        $posterTemplate->update($data);

        $posterTemplate->categories()->sync($validated['category_ids'] ?? []);

        $posterTemplate->load('categories');

        return response()->json([
            'success' => true,
            'message' => 'Template poster berhasil diperbarui.',
            'data' => $this->formatPosterTemplate($posterTemplate),
        ]);
    }

    public function destroy(PosterTemplate $posterTemplate)
    {
        $this->deletePosterImage($posterTemplate->image_url);

        $posterTemplate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Template poster berhasil dihapus.',
        ]);
    }

    private function uploadPosterImage($file, string $title): string
    {
        $filename = Str::slug($title) . '-' . time() . '.' . $file->getClientOriginalExtension();

        return $file->storeAs('poster-templates', $filename, 'public');
    }

    private function deletePosterImage(?string $imageUrl): void
    {
        if (!$imageUrl) {
            return;
        }

        $path = str_replace('/storage/', '', $imageUrl);

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

	private function formatPosterTemplate($template): array
{
    return [
        'id' => $template->id,
        'title' => $template->title,

        'image_url' => $template->image_url
            ? url('/files/' . ltrim(str_replace('/storage/', '', $template->image_url), '/'))
            : null,

        'thumbnail_url' => $template->thumbnail_url
            ? url('/files/' . ltrim(str_replace('/storage/', '', $template->thumbnail_url), '/'))
            : null,

        'wordpress_category_id' => $template->wordpress_category_id,
        'is_banner' => (bool) $template->is_banner,
        'banner_order' => (int) $template->banner_order,
        'is_featured' => (bool) $template->is_featured,
        'view_count' => (int) $template->view_count,
        'status' => $template->status,
        'created_at' => $template->created_at,
        'updated_at' => $template->updated_at,
        'categories' => $template->categories,
    ];
}

	 public function posterCategories()
    {
        $categories = PosterCategory::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get([
                'id',
                'wordpress_category_id',
                'name',
                'slug',
                'status',
            ]);

        return response()->json([
            'data' => $categories,
        ]);
    }
}