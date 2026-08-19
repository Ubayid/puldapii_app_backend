<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dakwah;
use App\Models\DakwahTag;
use Illuminate\Http\Request;

class DakwahTagsController extends Controller
{
     // GET /api/tags?per_page=50&q=fiqih
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 50);
        $q = trim((string) $request->query('q', ''));

        $data = DakwahTag::query()
            ->select('id', 'name', 'slug')
            ->withCount('dakwahs') // untuk kebutuhan filter (jumlah kajian per tag)
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('slug', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'List tags',
            'data' => $data
        ]);
    }

    // GET /api/tags/{idOrSlug}/dakwah?per_page=10
    public function dakwah(Request $request, $idOrSlug)
    {
        $perPage = (int) $request->query('per_page', 10);

        $tag = DakwahTag::query()
            ->select('id', 'name', 'slug')
            ->when(is_numeric($idOrSlug), function ($q) use ($idOrSlug) {
                $q->where('id', (int) $idOrSlug);
            }, function ($q) use ($idOrSlug) {
                $q->where('slug', $idOrSlug);
            })
            ->first();

        if (!$tag) {
            return response()->json([
                'success' => false,
                'message' => 'Tag tidak ditemukan'
            ], 404);
        }

        $data = Dakwah::query()
            ->with(['ustadz:code,name,image', 'tags:id,name,slug'])
            ->whereHas('tags', function ($tq) use ($tag) {
                $tq->where('dakwah_tags.id', $tag->id);
            })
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
            'message' => 'List dakwah by tag',
            'tag' => $tag,
            'data' => $data
        ]);
    }

}
