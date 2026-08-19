<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GeocodeController extends Controller
{
    public function geocode(Request $request)
    {
        $qRaw = trim((string) $request->query('q', ''));
        if (mb_strlen($qRaw) < 3) {
            return response()->json(['ok' => false, 'message' => 'Query terlalu pendek'], 422);
        }

        // Bias Indonesia (tanpa "bounded" dulu supaya typo masih bisa ketemu)
        $baseParams = [
            'format' => 'json',
            'limit' => 8,
            'countrycodes' => 'id',
            'addressdetails' => 1,
            'accept-language' => 'id',
            'viewbox' => '94.5,6.5,141.5,-11.5', // bias Indonesia
            // 'bounded' => 1, // jangan dulu kalau mau typo lebih "toleran"
        ];

        // 1) Cari pakai query asli
        $data = $this->searchNominatim($qRaw, $baseParams);
        $usedQuery = $qRaw;
        $fallbackUsed = false;

        // 2) Kalau kosong, fallback: normalize + buang kata umum
        if (empty($data)) {
            $q2 = $this->normalizeQuery($qRaw);
            if ($q2 !== $qRaw && mb_strlen($q2) >= 3) {
                $data = $this->searchNominatim($q2, $baseParams);
                $usedQuery = $q2;
                $fallbackUsed = true;
            }
        }

        // 3) Kalau masih kosong, fallback lagi: ambil 2-3 token terpanjang
        if (empty($data)) {
            $q3 = $this->topTokensQuery($qRaw);
            if ($q3 && mb_strlen($q3) >= 3) {
                $data = $this->searchNominatim($q3, $baseParams);
                $usedQuery = $q3;
                $fallbackUsed = true;
            }
        }

        if (empty($data)) {
            return response()->json([
                'ok' => false,
                'message' => 'Lokasi tidak ditemukan (coba tulis nama tempat + kota, mis: "Masjid Al Ikhlas Depok")',
            ], 404);
        }

        $results = array_map(function ($x) {
            $addr = $x['address'] ?? [];

            $placeParts = array_filter([
                $addr['suburb'] ?? null,
                $addr['city_district'] ?? null,
                $addr['city'] ?? ($addr['town'] ?? ($addr['village'] ?? null)),
                $addr['county'] ?? null,
                $addr['state'] ?? null,
            ]);

            return [
                'place_id' => $x['place_id'] ?? null,
                'lat' => (float) ($x['lat'] ?? 0),
                'lng' => (float) ($x['lon'] ?? 0),
                'display_name' => $x['display_name'] ?? '',
                'place' => implode(', ', $placeParts),
                'address' => $addr,
            ];
        }, $data);

        return response()->json([
            'ok' => true,
            'query' => $qRaw,
            'used_query' => $usedQuery,
            'fallback_used' => $fallbackUsed,
            'results' => $results,
        ]);
    }

    private function searchNominatim(string $q, array $params): array
    {
        $res = Http::withHeaders([
                'User-Agent' => 'PuldapiiApp/1.0 (admin@domainmu.com)',
                'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
            ])
            ->timeout(10)
            ->get('https://nominatim.openstreetmap.org/search', array_merge($params, [
                'q' => $q,
            ]));

        if (!$res->ok()) return [];
        $json = $res->json();
        return is_array($json) ? $json : [];
    }

    private function normalizeQuery(string $q): string
    {
        $q = Str::of($q)
            ->lower()
            ->replaceMatches('/[^\pL\pN\s]/u', ' ') // buang simbol
            ->squish()
            ->toString();

        // stopwords umum (biar typo kecil tetap kebaca)
        $stop = [
            'masjid','musholla','mushola','surau',
            'jl','jln','jalan','kec','kecamatan','kab','kabupaten',
            'kota','prov','provinsi','rt','rw','no','nomor'
        ];

        $parts = array_filter(explode(' ', $q), function ($w) use ($stop) {
            return mb_strlen($w) >= 3 && !in_array($w, $stop, true);
        });

        return trim(implode(' ', $parts));
    }

    private function topTokensQuery(string $q): ?string
    {
        $q = Str::of($q)->lower()->replaceMatches('/[^\pL\pN\s]/u', ' ')->squish()->toString();
        $tokens = array_filter(explode(' ', $q), fn($w) => mb_strlen($w) >= 3);

        if (empty($tokens)) return null;

        usort($tokens, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $tokens = array_slice($tokens, 0, 3); // ambil 3 token terpanjang
        return implode(' ', $tokens);
    }

     public function reverse(Request $r)
    {
        $lat = $r->query('lat');
        $lng = $r->query('lng');

        if (!is_numeric($lat) || !is_numeric($lng)) {
            return response()->json(['ok' => false, 'message' => 'lat/lng tidak valid'], 422);
        }

        $res = Http::timeout(10)
            ->withHeaders(['User-Agent' => config('app.name', 'Laravel') . '/1.0'])
            ->get('https://nominatim.openstreetmap.org/reverse', [
                'lat' => $lat,
                'lon' => $lng,
                'format' => 'json',
                'addressdetails' => 1,
            ]);

        if (!$res->ok()) {
            return response()->json(['ok' => false, 'message' => 'Reverse geocode gagal'], 500);
        }

        $j = $res->json();

        return response()->json([
            'ok' => true,
            'result' => [
                'lat' => $j['lat'] ?? $lat,
                'lng' => $j['lon'] ?? $lng,
                'display_name' => $j['display_name'] ?? '',
                'place_id' => $j['place_id'] ?? null,
                'place' => $j['name'] ?? ($j['display_name'] ?? ''),
            ],
        ]);
    }
}
