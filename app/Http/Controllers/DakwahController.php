<?php

namespace App\Http\Controllers;

use App\Models\Dakwah;
use App\Models\DakwahTag;
use App\Models\Ustadz;
use App\Http\Services\FirebaseNotificationService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use GeniusTS\HijriDate\Hijri;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DakwahController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $q = trim((string) $request->query('q', ''));

        $tagSlugs = $request->query('tags'); // bisa array dari form: tags[]=online&tags[]=gratis
        if (is_string($tagSlugs)) {
            // kalau kamu mau support tags=online,gratis dari URL
            $tagSlugs = array_filter(array_map('trim', explode(',', $tagSlugs)));
        }

        $dakwah = Dakwah::query()
            ->with(['ustadz:code,name,image', 'tags:id,name,slug'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('title', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%")
                    ->orWhere('location_address', 'like', "%{$q}%")
                    ->orWhereHas('ustadz', function ($uq) use ($q) {
                        $uq->where('name', 'like', "%{$q}%")
                            ->orWhere('code', 'like', "%{$q}%");
                    });
                });
            })
            ->when(!empty($tagSlugs), function ($query) use ($tagSlugs) {
                $query->whereHas('tags', fn($tq) => $tq->whereIn('slug', $tagSlugs));
            })
            ->latest()
            ->paginate($perPage)
            ->appends($request->query());

        $dakwah->getCollection()->transform(function ($item) {
            if ($item->ustadz) {
                $item->ustadz->image_url = $item->ustadz->image
                    ? url('files/' . ltrim($item->ustadz->image, '/'))
                    : null;
            }
            return $item;
        });

        $allTags = DakwahTag::orderBy('name')->get(['id','name','slug']);

        return view('admin.dakwah.index', compact('dakwah', 'q', 'allTags', 'tagSlugs'));
    }

    public function create()
    {
        $ustadz = Ustadz::query()
            ->select('code', 'name')
            ->orderBy('name')
            ->get();

        $tags = DakwahTag::orderBy('name')->get(['id','name','slug']);
        return view('admin.dakwah.create', compact('ustadz', 'tags'));  
    }

    public function store(Request $request, FirebaseNotificationService $fcm)
    {
        $this->mergeTimeFields($request);
        $data = $this->validateData($request);

        // hijriah auto
        if (!empty($data['date'])) {
            $data['islamic_date'] = $this->makeHijriFromGregorian($data['date']);
        }

        // lokasi kosong => kosongkan turunan map
        if (empty($data['location'])) {
            $data['location_lat'] = null;
            $data['location_lng'] = null;
            $data['place_id'] = null;
            $data['location_address'] = null;
        } else {
            // fallback kalau address belum kebentuk dari autocomplete
            if (empty($data['location_address'])) {
                $data['location_address'] = $data['location'];
            }
        }

        $item = Dakwah::create($data);
        $item->tags()->sync($request->input('tag_ids', []));
    
    	try {
    $fcm->sendToTopic(
        topic: 'kajian',
        title: 'Kajian Terbaru',
        body: $item->title ?: 'Kajian terbaru telah ditambahkan.',
        data: [
            'type' => 'kajian',
            'id' => $item->id,
            'action' => 'created',
            'title' => $item->title,
        ]
    );
} catch (\Throwable $e) {
    Log::error('Gagal mengirim notifikasi kajian baru', [
        'error' => $e->getMessage(),
        'dakwah_id' => $item->id,
    ]);
}

        return redirect()
            ->route('admin.dakwah.index')
            ->with('success', 'Dakwah berhasil ditambahkan.');
    }

    public function show($id)
    {
        $item = Dakwah::query()
            ->with([
                'ustadz:code,name,image',
                'tags:id,name,slug',
            ])
            ->findOrFail((int) $id);

        if ($item->ustadz) {
            $item->ustadz->image_url = $item->ustadz->image
                ? url('files/' . ltrim($item->ustadz->image, '/'))
                : null;
        }

        return view('admin.dakwah.show', compact('item'));
    }

    public function edit($id)
    {
        $item = Dakwah::query()
            ->with(['ustadz:code,name', 'tags:id'])
            ->findOrFail((int) $id);

        $ustadz = Ustadz::query()
            ->select('code', 'name')
            ->orderBy('name')
            ->get();

        $parsed = $this->splitTimeForForm($item->time);

        // tempelin ke $item biar Blade kamu yang sekarang langsung jalan
        $item->time_start = $parsed['time_start'];
        $item->time_end   = $parsed['time_end'];
        $item->time_tz    = $parsed['time_tz'];

        $tags = DakwahTag::orderBy('name')->get(['id','name','slug']);
        $selectedTagIds = $item->tags->pluck('id')->all();

        return view('admin.dakwah.edit', compact('item', 'ustadz', 'tags', 'selectedTagIds'));
    }

    public function update(Request $request, $id, FirebaseNotificationService $fcm)
    {
        $item = Dakwah::findOrFail((int) $id);

        $this->mergeTimeFields($request);
        $data = $this->validateData($request);

        if (!empty($data['date'])) {
            $data['islamic_date'] = $this->makeHijriFromGregorian($data['date']);
        } else {
            $data['islamic_date'] = null;
        }

        if (empty($data['location'])) {
            $data['location_lat'] = null;
            $data['location_lng'] = null;
            $data['place_id'] = null;
            $data['location_address'] = null;
        } else {
            if (empty($data['location_address'])) {
                $data['location_address'] = $data['location'];
            }
        }

        $item->update($data);
        $item->tags()->sync($request->input('tag_ids', []));
    
    	try {
    $fcm->sendToTopic(
        topic: 'kajian',
        title: 'Kajian Diperbarui',
        body: $item->title ?: 'Informasi kajian telah diperbarui.',
        data: [
            'type' => 'kajian',
            'id' => $item->id,
            'action' => 'updated',
            'title' => $item->title,
        ]
    );
} catch (\Throwable $e) {
    Log::error('Gagal mengirim notifikasi update kajian', [
        'error' => $e->getMessage(),
        'dakwah_id' => $item->id,
    ]);
}

        return redirect()
            ->route('admin.dakwah.index')
            ->with('success', 'Dakwah berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = Dakwah::findOrFail((int) $id);
        $item->delete();

        return redirect()
            ->route('admin.dakwah.index')
            ->with('success', 'Dakwah berhasil dihapus.');
    }

    private function mergeTimeFields(Request $request): void
    {
        $start = trim((string) $request->input('time_start', '')); // "16:00"
        $end   = trim((string) $request->input('time_end', ''));   // "18:00"
        $tz    = trim((string) $request->input('time_tz', 'WIB')); // "WIB"

        $tz = $tz ?: '';

        $startDot = $start ? str_replace(':', '.', $start) : '';
        $endDot   = $end ? str_replace(':', '.', $end) : '';

        if ($startDot && $endDot) {
            $time = "{$startDot} - {$endDot}" . ($tz ? " {$tz}" : '');
        } elseif ($startDot) {
            $time = "{$startDot}" . ($tz ? " {$tz}" : '');
        } else {
            $time = null;
        }

        $request->merge(['time' => $time]);
    }

    private function splitTimeForForm(?string $time): array
    {
        // default
        $out = [
            'time_start' => null,
            'time_end'   => null,
            'time_tz'    => 'WIB',
        ];

        if (!$time) return $out;

        $time = trim($time);

        // contoh yang didukung:
        // "16.00 - 18.00 WIB"
        // "16.00 WIB"
        // "16.00 - 18.00"
        $re = '/^(\d{1,2})[.:](\d{2})(?:\s*-\s*(\d{1,2})[.:](\d{2}))?(?:\s*(WIB|WITA|WIT|UTC|GMT\+\d{1,2}))?$/i';

        if (preg_match($re, $time, $m)) {
            $out['time_start'] = sprintf('%02d:%02d', (int)$m[1], (int)$m[2]);

            if (!empty($m[3])) {
                $out['time_end'] = sprintf('%02d:%02d', (int)$m[3], (int)$m[4]);
            }

            if (!empty($m[5])) {
                $out['time_tz'] = strtoupper($m[5]);
            }
        }

        return $out;
    }

    private function makeHijriFromGregorian(string $dateYmd): string
    {
        $g = Carbon::parse($dateYmd)->timezone('Asia/Jakarta');
        $h = Hijri::convertToHijri($g->format('Y-m-d'));

        $bulanHijri = [
            1 => 'Muharram', 2 => 'Safar', 3 => 'Rabiul Awal', 4 => 'Rabiul Akhir',
            5 => 'Jumadil Awal', 6 => 'Jumadil Akhir', 7 => 'Rajab', 8 => 'Syaban',
            9 => 'Ramadan', 10 => 'Syawal', 11 => 'Zulkaidah', 12 => 'Zulhijjah',
        ];

        $hd = (int) ($h->day ?? $h->d ?? 0);
        $hm = (int) ($h->month ?? $h->m ?? 0);
        $hy = (int) ($h->year ?? $h->y ?? 0);

        return $hd . ' ' . ($bulanHijri[$hm] ?? '') . ' ' . $hy . ' H';
    }

    private function shortPlaceName(array $it): string
    {
        $addr = $it['address'] ?? [];
        return $it['name']
            ?? $addr['amenity']
            ?? $addr['building']
            ?? $addr['tourism']
            ?? $addr['shop']
            ?? $addr['place']
            ?? '';
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'ustadz_code'  => ['required', 'string', 'max:20', Rule::exists('ustadz', 'code')],
            'title'        => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],

            'date'         => ['nullable', 'date'],
            'islamic_date' => ['nullable', 'string', 'max:100'],

            // input tambahan untuk bikin "time" (tidak disimpan ke DB)
            'time_start'   => ['nullable', 'date_format:H:i'],
            'time_end'     => ['nullable', 'date_format:H:i'],
            'time_tz'      => ['nullable', 'string', Rule::in(['WIB','WITA','WIT','UTC','GMT+7','GMT+8','GMT+9'])],

            // hasil mergeTimeFields
            'time'         => ['nullable', 'string', 'max:50'],

            'location'     => ['nullable', 'string', 'max:255'],

            // ===== Google Maps fields =====
            'location_address' => ['nullable', 'string', 'max:255'],
            'location_lat'     => ['nullable', 'numeric', 'between:-90,90'],
            'location_lng'     => ['nullable', 'numeric', 'between:-180,180'],
            'place_id'         => ['nullable', 'string', 'max:255'],

            'tag_ids'   => ['nullable', 'array'],
            'tag_ids.*' => ['integer', Rule::exists('dakwah_tags', 'id')],
        ]);
    }

    
}