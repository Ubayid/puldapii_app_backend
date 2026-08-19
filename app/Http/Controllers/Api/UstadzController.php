<?php

namespace App\Http\Controllers\Api;

use App\Models\Ustadz;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UstadzController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $data = Ustadz::query()
            ->with(['roles:id,slug,name', 'expertises:id,name',]) // ✅ load roles
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $data->getCollection()->transform(function ($item) {
            $item->image_url = $item->image
                ? url('files/' . ltrim($item->image, '/'))
                : null;

            // opsional: rapihin roles + ambil pivot is_available
            $item->roles = $item->roles->map(function ($r) {
                return [
                    'id' => $r->id,
                    'slug' => $r->slug,
                    'name' => $r->name,
                    'is_available' => (int) ($r->pivot->is_available ?? 0),
                ];
            });
        
        $item->expertises = $item->expertises->map(function ($e) {
        return [
            'id' => $e->id,
            'name' => $e->name,
        ];
    });

            return $item;
        });

        return response()->json([
            'success' => true,
            'message' => 'List profile ustadz',
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $ustadz = Ustadz::query()
            ->with(['roles:id,slug,name', 'expertises:id,name',]) // ✅ load roles
            ->find((int) $id);

        if (!$ustadz) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan',
            ], 404);
        }

        $ustadz->image_url = $ustadz->image
            ? url('files/' . ltrim($ustadz->image, '/'))
            : null;

        // opsional: rapihin roles + pivot
        $ustadz->roles = $ustadz->roles->map(function ($r) {
            return [
                'id' => $r->id,
                'slug' => $r->slug,
                'name' => $r->name,
                'is_available' => (int) ($r->pivot->is_available ?? 0),
            ];
        });
    
   		$ustadz->expertises = $ustadz->expertises->map(function ($e) {
    		return [
        		'id' => $e->id,
        		'name' => $e->name,
    		];
		});

        return response()->json([
            'success' => true,
            'message' => 'Detail profil ustadz',
            'data' => $ustadz,
        ]);
    }
 
    public function showByCode($code)
    {
        $ustadz = Ustadz::where('code', $code)->with(['roles:id,slug,name', 'expertises:id,name',])->first();

        if (!$ustadz) {
            return response()->json([
                'success' => false,
                'message' => 'Profil tidak ditemukan',
            ], 404);
        }

        $ustadz->image_url = $ustadz->image
            ? url('files/' . ltrim($ustadz->image, '/'))
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Detail profil ustadz',
            'data' => $ustadz,
        ]);
    }

}
