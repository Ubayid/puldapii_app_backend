<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DzikirPP;

class DzikirPPController extends Controller
{
     public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 20);
        $keyword = trim((string) $request->get('q', ''));
        $waktu = trim((string) $request->get('waktu', ''));

        $query = DzikirPP::query();

        if ($waktu !== '') {
            $query->where('waktu', $waktu);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('slug', 'like', "%{$keyword}%")
                  ->orWhere('arabic', 'like', "%{$keyword}%")
                  ->orWhere('arti', 'like', "%{$keyword}%")
                  ->orWhere('penjelasan', 'like', "%{$keyword}%");
            });
        }

        $data = $query->orderBy('id_dzikir_pp', 'asc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function show(int $id)
    {
        $data = DzikirPP::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

	public function showBySlug(string $slug)
{
    $data = DzikirPP::where('slug', $slug)->firstOrFail();

    return response()->json([
        'success' => true,
        'data' => $data,
    ]);
}
}
