<?php

namespace App\Http\Controllers\Api;

use App\Models\Dakwah;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DakwahController extends Controller
{
    // GET /api/dakwah?per_page=10
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);

        $data = Dakwah::query()
            ->with(['ustadz:code,name,image', 
                    'tags:id,name,slug', // <-- tambah ini
            ])
            ->latest()
            ->paginate($perPage);

        // tambahin ustadz.image_url
        $data->getCollection()->transform(function ($item) {
            if ($item->ustadz) {
               $item->ustadz->image_url = $item->ustadz->image
                ? url('files/' . ltrim($item->ustadz->image, '/'))
                : null;
            }
            return $item;
        });

        return response()->json([
            'success' => true,
            'message' => 'List dakwah',
            'data' => $data
        ]);
    }

    // GET /api/dakwah/{id}
    public function show($id)
    {
        $dakwah = Dakwah::query()
            ->with(['ustadz:code,name,image', 
                    'tags:id,name,slug', // <-- tambah ini
            ])
            ->find((int) $id);

        if (!$dakwah) {
            return response()->json([
                'success' => false,
                'message' => 'Dakwah tidak ditemukan'
            ], 404);
        }

        if ($dakwah->ustadz) {
            $dakwah->ustadz->image_url = $dakwah->ustadz->image
                ? url('files/' . ltrim($dakwah->ustadz->image, '/'))
                : null;
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail dakwah',
            'data' => $dakwah
        ]);
    }
}
