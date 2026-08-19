<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ustadz;
use App\Models\Consultation;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;


class ConsultationController extends Controller
{
    /**
     * USER: Kirim konsultasi satu arah.
     */
public function store(Request $request): JsonResponse
{
    $validated = $request->validate([
        'expertise_id' => ['required', 'exists:expertises,id'],
        'title' => ['required', 'string', 'max:255'],
        'question' => ['required', 'string', 'min:10'],
    ]);

    $consultation = DB::transaction(function () use ($request, $validated) {
        $consultation = Consultation::create([
            'user_id' => $request->user()->id,
            'ustadz_id' => null,
            'expertise_id' => $validated['expertise_id'],
            'title' => $validated['title'],
            'question' => $validated['question'],
            'status' => 'pending',
        ]);

        /**
         * Notifikasi untuk semua ustadz yang punya expertise sesuai
         * dengan kategori konsultasi yang dipilih user.
         */
        $ustadzList = Ustadz::query()
            ->whereHas('expertises', function ($query) use ($validated) {
                $query->where('expertises.id', $validated['expertise_id']);
            })
            ->whereNotNull('user_id')
            ->get();

        foreach ($ustadzList as $ustadz) {
            AppNotification::create([
                'user_id' => $ustadz->user_id,
                'title' => 'Pengajuan Konsultasi Baru',
                'message' => 'Ada konsultasi baru sesuai kategori keahlian Anda.',
                'type' => 'consultation_submitted',
                'reference_id' => $consultation->id,
                'is_read' => false,
            ]);
        }

        return $consultation;
    });

    return response()->json([
        'success' => true,
        'message' => 'Konsultasi berhasil dikirim',
        'data' => $consultation->load([
            'expertise:id,name',
        ]),
    ], 201);
}

    /**
     * USER: Lihat daftar konsultasi miliknya.
     */
    public function myConsultations(Request $request): JsonResponse
    {
        $data = Consultation::query()
            ->where('user_id', $request->user()->id)
            ->with([
                'ustadz:id,name,title,image',
                'expertise:id,name',
            ])
            ->latest()
            ->paginate((int) $request->query('per_page', 10))
            ->withQueryString();

        return response()->json([
            'success' => true,
            'message' => 'List konsultasi saya',
            'data' => $data,
        ]);
    }

    /**
     * USER: Lihat detail konsultasi miliknya.
     */
    public function showMyConsultation(Request $request, int $id): JsonResponse
    {
        $consultation = Consultation::query()
            ->where('user_id', $request->user()->id)
            ->with([
                'ustadz:id,name,title,image',
                'expertise:id,name',
            ])
            ->find($id);

        if (!$consultation) {
            return response()->json([
                'success' => false,
                'message' => 'Konsultasi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail konsultasi',
            'data' => $consultation,
        ]);
    }

    /**
     * USTADZ: Lihat konsultasi yang masuk ke dirinya.
     */
 public function ustadzConsultations(Request $request): JsonResponse
{
    $ustadz = $this->getAuthenticatedUstadz($request);

    if (!$ustadz) {
        return response()->json([
            'success' => false,
            'message' => 'Akun ini belum terhubung dengan data ustadz',
        ], 404);
    }

    $expertiseIds = $ustadz->expertises()->pluck('expertises.id');

    $perPage = (int) $request->query('per_page', 7);

    if ($perPage < 1) {
        $perPage = 7;
    }

    $baseQuery = Consultation::query()
        ->whereIn('expertise_id', $expertiseIds)
        ->where(function ($query) use ($ustadz) {
            $query->whereNull('ustadz_id')
                ->orWhere('ustadz_id', $ustadz->id);
        });

    $totalBelumDijawab = (clone $baseQuery)
        ->where('status', '!=', 'answered')
        ->count();

    $totalSudahDijawab = (clone $baseQuery)
        ->where('status', 'answered')
        ->count();

    $data = (clone $baseQuery)
        ->with([
            'user:id,name,email,phone',
            'ustadz:id,name,title,image',
            'expertise:id,name',
        ])
        ->orderByRaw("CASE WHEN status = 'answered' THEN 1 ELSE 0 END")
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return response()->json([
        'success' => true,
        'message' => 'List konsultasi untuk ustadz',
        'data' => $data,
        'summary' => [
            'belum_dijawab' => $totalBelumDijawab,
            'sudah_dijawab' => $totalSudahDijawab,
        ],
    ]);
}
    /**
     * USTADZ: Lihat detail konsultasi.
     */
public function showUstadzConsultation(Request $request, int $id): JsonResponse
{
    $ustadz = $this->getAuthenticatedUstadz($request);

    if (!$ustadz) {
        return response()->json([
            'success' => false,
            'message' => 'Akun ini belum terhubung dengan data ustadz',
        ], 404);
    }

    $expertiseIds = $ustadz->expertises()->pluck('expertises.id');

    $consultation = Consultation::query()
        ->where('id', $id)
        ->whereIn('expertise_id', $expertiseIds)
        ->where(function ($query) use ($ustadz) {
            $query->whereNull('ustadz_id')
                ->orWhere('ustadz_id', $ustadz->id);
        })
        ->with([
            'user:id,name,email,phone',
            'ustadz:id,name,title,image',
            'expertise:id,name',
        ])
        ->first();

    if (!$consultation) {
        return response()->json([
            'success' => false,
            'message' => 'Konsultasi tidak ditemukan',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Detail konsultasi ustadz',
        'data' => $consultation,
    ]);
}

    /**
     * USTADZ: Jawab konsultasi.
     */
public function answer(Request $request, int $id): JsonResponse
{
    $validated = $request->validate([
        'answer' => ['required', 'string', 'min:10'],
    ]);

    $ustadz = $this->getAuthenticatedUstadz($request);

    if (!$ustadz) {
        return response()->json([
            'success' => false,
            'message' => 'Akun ini belum terhubung dengan data ustadz',
        ], 404);
    }

    $consultation = Consultation::query()->find($id);

    if (!$consultation) {
        return response()->json([
            'success' => false,
            'message' => 'Konsultasi tidak ditemukan',
        ], 404);
    }

    if ($consultation->status === 'answered') {
        return response()->json([
            'success' => false,
            'message' => 'Konsultasi ini sudah dijawab',
        ], 422);
    }

    if ($consultation->ustadz_id !== null && $consultation->ustadz_id !== $ustadz->id) {
        return response()->json([
            'success' => false,
            'message' => 'Konsultasi ini sudah diambil oleh ustadz lain',
        ], 403);
    }

    $hasExpertise = $ustadz->expertises()
        ->where('expertises.id', $consultation->expertise_id)
        ->exists();

    if (!$hasExpertise) {
        return response()->json([
            'success' => false,
            'message' => 'Ustadz tidak memiliki kategori konsultasi ini',
        ], 403);
    }

    DB::transaction(function () use ($consultation, $ustadz, $validated) {
        $consultation->update([
            'ustadz_id' => $ustadz->id,
            'answer' => $validated['answer'],
            'answered_at' => now(),
            'status' => 'answered',
        ]);

        /**
         * Notifikasi untuk user pemilik konsultasi.
         */
        AppNotification::create([
            'user_id' => $consultation->user_id,
            'title' => 'Konsultasi Dijawab',
            'message' => 'Pertanyaan konsultasi Anda sudah dijawab.',
            'type' => 'consultation_answered',
            'reference_id' => $consultation->id,
            'is_read' => false,
        ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Jawaban konsultasi berhasil dikirim',
        'data' => $consultation->fresh()->load([
            'user:id,name,email,phone',
            'ustadz:id,name,title,image',
            'expertise:id,name',
        ]),
    ]);
}

private function getAuthenticatedUstadz(Request $request): ?Ustadz
    {
        return Ustadz::where('user_id', $request->user()->id)->first();
    }
}