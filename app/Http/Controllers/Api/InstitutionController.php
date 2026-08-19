<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            ->paginate($perPage);

        $institutions->getCollection()->transform(function ($institution) {
            return [
                'id' => $institution->id,
                'name' => $institution->name,
                'slug' => $institution->slug,

                'logo' => $institution->logo,
                'logo_url' => $this->fileUrl($institution->logo),

                'cover_image' => $institution->cover_image,
                'cover_image_url' => $this->fileUrl($institution->cover_image),

                'institution_type' => $institution->institution_type,
                'sector' => $institution->sector,

                'province' => $institution->province,
                'city' => $institution->city,
                'address' => $institution->address,

                'joined_year' => $institution->joined_year,
                'description' => $institution->description,

                'status' => $institution->status,
                'verification_status' => $institution->verification_status,

                'whatsapp' => $institution->whatsapp,
                'email' => $institution->email,
                'website' => $institution->website,
                'location_url' => $institution->location_url,

                'is_active' => (bool) $institution->is_active,

                'programs_count' => $institution->programs_count,
                'galleries_count' => $institution->galleries_count,

                'created_at' => $institution->created_at,
                'updated_at' => $institution->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar institution berhasil diambil.',
            'data' => $institutions,
        ]);
    }

	public function stats()
{
    $stats = Institution::query()
        ->selectRaw('COUNT(*) as total_institutions')
        ->selectRaw("
            COUNT(
                DISTINCT CASE
                    WHEN province IS NOT NULL AND province != ''
                    THEN province
                END
            ) as total_provinces
        ")
        ->selectRaw("
            COUNT(
                DISTINCT CASE
                    WHEN city IS NOT NULL AND city != ''
                    THEN city
                END
            ) as total_cities
        ")
        ->selectRaw("
            SUM(
                CASE
                    WHEN LOWER(TRIM(verification_status)) IN (
                        'verified',
                        'terverifikasi'
                    )
                    THEN 1
                    ELSE 0
                END
            ) as total_verified
        ")
        ->first();

    return response()->json([
        'success' => true,
        'message' => 'Statistik institution berhasil diambil.',
        'data' => [
            'total_institutions' => (int) $stats->total_institutions,
            'total_provinces' => (int) $stats->total_provinces,
            'total_cities' => (int) $stats->total_cities,
            'total_verified' => (int) $stats->total_verified,
        ],
    ]);
}

    public function show(Institution $institution)
    {
        $institution->load([
            'programs' => fn ($query) => $query->orderBy('sort_order'),
            'galleries' => fn ($query) => $query->orderBy('sort_order'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail institution berhasil diambil.',
            'data' => [
                'id' => $institution->id,
                'name' => $institution->name,
                'slug' => $institution->slug,

                'logo' => $institution->logo,
                'logo_url' => $this->fileUrl($institution->logo),

                'cover_image' => $institution->cover_image,
                'cover_image_url' => $this->fileUrl($institution->cover_image),

                'institution_type' => $institution->institution_type,
                'sector' => $institution->sector,

                'province' => $institution->province,
                'city' => $institution->city,
                'address' => $institution->address,

                'joined_year' => $institution->joined_year,
                'description' => $institution->description,

                'status' => $institution->status,
                'verification_status' => $institution->verification_status,

                'whatsapp' => $institution->whatsapp,
                'email' => $institution->email,
                'website' => $institution->website,
                'location_url' => $institution->location_url,

                'is_active' => (bool) $institution->is_active,

                'programs' => $institution->programs->map(function ($program) {
                    return [
                        'id' => $program->id,
                        'title' => $program->title,
                        'description' => $program->description,
                        'image' => $program->image,
                        'image_url' => $this->fileUrl($program->image),
                        'is_active' => (bool) $program->is_active,
                        'sort_order' => $program->sort_order,
                    ];
                }),

                'galleries' => $institution->galleries->map(function ($gallery) {
                    return [
                        'id' => $gallery->id,
                        'title' => $gallery->title,
                        'description' => $gallery->description,
                        'image' => $gallery->image,
                        'image_url' => $this->fileUrl($gallery->image),
                        'is_active' => (bool) $gallery->is_active,
                        'sort_order' => $gallery->sort_order,
                    ];
                }),

                'created_at' => $institution->created_at,
                'updated_at' => $institution->updated_at,
            ],
        ]);
    }

    private function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return url(Storage::disk('public')->url($path));
    }
}