<?php

namespace App\Http\Controllers;

use App\Http\Services\FirebaseNotificationService;
use App\Models\Consultation;
use App\Models\Expertise;
use App\Models\User;
use App\Models\Ustadz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    /**
     * Menampilkan semua konsultasi.
     */
   	public function index(Request $request)
{
    $q = $request->get('q');
    $perPage = $request->get('per_page', 10);

    $consultations = Consultation::with(['user', 'ustadz', 'expertise'])
        ->when($q, function ($query) use ($q) {
            $query->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('question', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($query) use ($q) {
                        $query->where('name', 'like', "%{$q}%")
                              ->orWhere('email', 'like', "%{$q}%");
                    })
                    ->orWhereHas('ustadz', function ($query) use ($q) {
                        $query->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('expertise', function ($query) use ($q) {
                        $query->where('name', 'like', "%{$q}%");
                    });
            });
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();

    return view('admin.consultations.index', compact('consultations', 'q'));
}

    /**
     * Menampilkan form tambah konsultasi.
     */
    public function create()
{
    $consultation = new Consultation();

    $users = User::orderBy('name')->get();
    $expertises = Expertise::orderBy('name')->get();

    return view('admin.consultations.create', compact(
        'consultation',
        'users',
        'expertises'
    ));
}

    /**
     * Menyimpan konsultasi baru.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'expertise_id' => 'required|exists:expertises,id',
        'title' => 'required|string|max:255',
        'question' => 'required|string',
    ]);

    $validated['ustadz_id'] = null;
    $validated['answer'] = null;
    $validated['answered_at'] = null;
    $validated['status'] = 'pending';

    Consultation::create($validated);

    return redirect()
        ->route('admin.consultations.index')
        ->with('success', 'Pertanyaan berhasil dibuat dan menunggu jawaban ustadz.');
}

    /**
     * Menampilkan detail konsultasi.
     */
  	public function show(Consultation $consultation)
	{
    	$consultation->load(['user', 'ustadz', 'expertise']);

    	return view('admin.consultations.show', compact('consultation'));
	}
	
    /**
     * Menampilkan form edit konsultasi.
     */
   public function edit(Consultation $consultation)
{
    $consultation->load(['user', 'expertise', 'ustadz']);

    $ustadzs = Ustadz::query()
        ->whereHas('expertises', function ($query) use ($consultation) {
            $query->where('expertises.id', $consultation->expertise_id);
        })
        ->orderBy('name')
        ->get();

    return view('admin.consultations.answer', compact(
        'consultation',
        'ustadzs'
    ));
}

    /**
     * Mengupdate konsultasi.
     */
    public function update(Request $request, Consultation $consultation)
    {
        $request->validate([
            'ustadz_id' => 'required|exists:ustadz,id',
            'expertise_id' => 'required|exists:expertises,id',
            'title' => 'required|string|max:255',
            'question' => 'required|string',
            'status' => 'nullable|string',
        ]);

        $consultation->update([
            'ustadz_id' => $request->ustadz_id,
            'expertise_id' => $request->expertise_id,
            'title' => $request->title,
            'question' => $request->question,
            'status' => $request->status ?? $consultation->status,
        ]);

        return redirect()
            ->route('admin.consultations.index')
            ->with('success', 'Konsultasi berhasil diperbarui.');
    }

    /**
     * Menjawab konsultasi oleh ustadz/admin.
     */
    public function answer(Request $request, Consultation $consultation, FirebaseNotificationService $firebase) 
{
    $request->validate([
        'ustadz_id' => [
            'required',
            Rule::exists((new Ustadz)->getTable(), 'id'),
        ],
        'answer' => 'required|string',
    ]);

    $hasExpertise = Ustadz::query()
        ->where('id', $request->ustadz_id)
        ->whereHas('expertises', function ($query) use ($consultation) {
            $query->where('expertises.id', $consultation->expertise_id);
        })
        ->exists();

    if (!$hasExpertise) {
        return back()
            ->withErrors([
                'ustadz_id' => 'Ustadz ini tidak memiliki keahlian sesuai kategori konsultasi.',
            ])
            ->withInput();
    }

    $consultation->update([
        'ustadz_id' => $request->ustadz_id,
        'answer' => $request->answer,
        'answered_at' => now(),
        'status' => 'answered',
    ]);

    $consultation->load('user');

    $user = $consultation->user;

    if ($user && $user->fcm_token) {
        $firebase->sendToToken(
            token: $user->fcm_token,
            title: 'Konsultasi Sudah Dijawab',
            body: 'Pertanyaan Anda telah dijawab.',
            data: [
                'type' => 'consultation_answered',
                'id' => (string) $consultation->id,
                'consultation_id' => (string) $consultation->id,
            ],
        );
    }

    return redirect()
        ->route('admin.consultations.show', $consultation->id)
        ->with('success', 'Jawaban konsultasi berhasil disimpan.');
}
    /**
     * Menghapus konsultasi.
     */
    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()
            ->route('admin.consultations.index')
            ->with('success', 'Konsultasi berhasil dihapus.');
    }
}