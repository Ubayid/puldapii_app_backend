<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PosterCategory;
use App\Models\PosterTemplate;
use App\Http\Services\FirebaseNotificationService;
use Illuminate\Support\Facades\Log;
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
        }

        if ($request->filled('poster_category_id')) {
            $query->whereHas('categories', function ($categoryQuery) use ($request) {
                $categoryQuery->where('poster_categories.id', $request->poster_category_id);
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'banner') {
                $query->where('is_banner', true);
            }

            if ($request->type === 'featured') {
                $query->where('is_featured', true);
            }
        }

        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search');

        $categories = PosterCategory::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        $templates = $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.poster-templates.index', compact(
            'templates',
            'perPage',
            'search',
            'categories'
        ));
    }

    public function create()
    {
        $categories = PosterCategory::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('admin.poster-templates.create', compact('categories'));
    }

    public function store(Request $request, FirebaseNotificationService $fcm)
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

        $imagePath = $this->uploadPosterImage($request->file('image'), $validated['title']);

        $template = PosterTemplate::create([
            'title' => $validated['title'],
            'image_url' => Storage::url($imagePath),
            'is_banner' => $request->boolean('is_banner'),
            'banner_order' => $validated['banner_order'] ?? 0,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $validated['status'],
        ]);

        $template->categories()->sync($validated['category_ids'] ?? []);
    
    	if ($template->status === 'published') {
    try {
        $fcm->sendToTopic(
            topic: 'poster_dakwah',
            title: 'Poster Dakwah Terbaru',
            body: $template->title ?: 'Poster dakwah baru telah ditambahkan',
            data: [
                'type' => 'poster_dakwah',
                'id' => $template->id,
                'title' => $template->title,
            ]
        );
    } catch (\Throwable $e) {
        Log::error('Gagal mengirim notifikasi poster dakwah', [
            'error' => $e->getMessage(),
            'poster_template_id' => $template->id,
        ]);
    }
}

        return redirect()
            ->route('admin.poster-templates.index')
            ->with('success', 'Template poster berhasil ditambahkan.');
    }

    public function show(PosterTemplate $posterTemplate)
    {
        $posterTemplate->load('categories');

        return view('admin.poster-templates.show', compact('posterTemplate'));
    }

    public function edit(PosterTemplate $posterTemplate)
    {
        $posterTemplate->load('categories');

        $categories = PosterCategory::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('admin.poster-templates.edit', compact(
            'posterTemplate',
            'categories'
        ));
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

            $imagePath = $this->uploadPosterImage($request->file('image'), $validated['title']);
            $data['image_url'] = Storage::url($imagePath);
        }

        $posterTemplate->update($data);

        $posterTemplate->categories()->sync($validated['category_ids'] ?? []);

        return redirect()
            ->route('admin.poster-templates.index')
            ->with('success', 'Template poster berhasil diperbarui.');
    }

    public function destroy(PosterTemplate $posterTemplate)
    {
        $this->deletePosterImage($posterTemplate->image_url);

        $posterTemplate->delete();

        return redirect()
            ->route('admin.poster-templates.index')
            ->with('success', 'Template poster berhasil dihapus.');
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
}