<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionGallery;
use App\Models\InstitutionProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InstitutionController extends Controller
{
    public function index(Request $request)
{
    $q = trim($request->get('q', ''));
    $perPage = (int) $request->get('per_page', 10);

    if (! in_array($perPage, [10, 25, 50, 100])) {
        $perPage = 10;
    }

    $institutions = Institution::query()
        ->withCount(['programs', 'galleries'])
        ->when($q, function ($query) use ($q) {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('institution_type', 'like', "%{$q}%")
                    ->orWhere('sector', 'like', "%{$q}%")
                    ->orWhere('province', 'like', "%{$q}%")
                    ->orWhere('city', 'like', "%{$q}%");
            });
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('admin.institutions.index', compact(
        'institutions',
        'q',
        'perPage'
    ));
}

    public function create()
    {
        return view('admin.institutions.create');
    }

    public function store(Request $request)
    {
    	
        $validated = $this->validateInstitution($request);

        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('institutions/logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('institutions/covers', 'public');
        }

        Institution::create($validated);

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Institution created successfully.');
    }

    public function show(Institution $institution)
    {
        $institution->load([
            'programs' => fn ($query) => $query->orderBy('sort_order'),
            'galleries' => fn ($query) => $query->orderBy('sort_order'),
        ]);

        return view('admin.institutions.show', compact('institution'));
    }

    public function edit(Institution $institution)
    {
        $institution->load([
            'programs' => fn ($query) => $query->orderBy('sort_order'),
            'galleries' => fn ($query) => $query->orderBy('sort_order'),
        ]);

        return view('admin.institutions.edit', compact('institution'));
    }

    public function update(Request $request, Institution $institution)
    {
        $validated = $this->validateInstitution($request);

        if ($institution->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $institution->id);
        }

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            if ($institution->logo) {
                Storage::disk('public')->delete($institution->logo);
            }

            $validated['logo'] = $request->file('logo')->store('institutions/logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($institution->cover_image) {
                Storage::disk('public')->delete($institution->cover_image);
            }

            $validated['cover_image'] = $request->file('cover_image')->store('institutions/covers', 'public');
        }

        $institution->update($validated);

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Institution updated successfully.');
    }

    public function destroy(Institution $institution)
    {
        $institution->delete();

        return redirect()
            ->route('admin.institutions.index')
            ->with('success', 'Institution deleted successfully.');
    }

    public function storeProgram(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['institution_id'] = $institution->id;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('institutions/programs', 'public');
        }

        InstitutionProgram::create($validated);

        return back()->with('success', 'Program added successfully.');
    }

    public function updateProgram(Request $request, InstitutionProgram $program)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($program->image) {
                Storage::disk('public')->delete($program->image);
            }

            $validated['image'] = $request->file('image')->store('institutions/programs', 'public');
        }

        $program->update($validated);

        return back()->with('success', 'Program updated successfully.');
    }

    public function destroyProgram(InstitutionProgram $program)
    {
        if ($program->image) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return back()->with('success', 'Program deleted successfully.');
    }

    public function storeGallery(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['institution_id'] = $institution->id;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['image'] = $request->file('image')->store('institutions/galleries', 'public');

        InstitutionGallery::create($validated);

        return back()->with('success', 'Gallery added successfully.');
    }

    public function updateGallery(Request $request, InstitutionGallery $gallery)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }

            $validated['image'] = $request->file('image')->store('institutions/galleries', 'public');
        }

        $gallery->update($validated);

        return back()->with('success', 'Gallery updated successfully.');
    }

    public function destroyGallery(InstitutionGallery $gallery)
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return back()->with('success', 'Gallery deleted successfully.');
    }

    private function validateInstitution(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],

            'institution_type' => ['nullable', 'string', 'max:255'],
            'sector' => ['nullable', 'string', 'max:255'],

            'province' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],

            'joined_year' => ['nullable', 'integer', 'digits:4'],

            'description' => ['nullable', 'string'],

            'status' => ['required', 'in:active,inactive'],
            'verification_status' => ['required', 'in:verified,unverified'],

            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'location_url' => ['nullable', 'string'],

            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Institution::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        return $slug;
    }
}