<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookRecipientApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookRecipientApplicationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],

            'institution_name' => ['required', 'string', 'max:255'],
            'responsible_name' => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:30'],

            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],

            'institution_type' => ['required', 'string', 'max:100'],

            'requested_quantity' => ['required', 'integer', 'min:1'],
            'people_count' => ['nullable', 'integer', 'min:1'],

            'reason' => ['nullable', 'string'],

            'institution_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],

            'is_confirmed' => ['required', 'accepted'],
        ], [
            'book_id.required' => 'Buku wajib dipilih.',
            'book_id.exists' => 'Buku yang dipilih tidak ditemukan.',

            'institution_name.required' => 'Nama lembaga wajib diisi.',
            'responsible_name.required' => 'Nama penanggung jawab wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',

            'address.required' => 'Alamat lengkap wajib diisi.',
            'city.required' => 'Kota / Kabupaten wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',

            'institution_type.required' => 'Jenis lembaga wajib dipilih.',

            'requested_quantity.required' => 'Jumlah buku wajib diisi.',
            'requested_quantity.integer' => 'Jumlah buku harus berupa angka.',
            'requested_quantity.min' => 'Jumlah buku minimal 1.',

            'people_count.integer' => 'Jumlah jamaah / santri harus berupa angka.',

            'institution_photo.image' => 'File harus berupa gambar.',
            'institution_photo.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'institution_photo.max' => 'Ukuran foto maksimal 5MB.',

            'is_confirmed.required' => 'Konfirmasi data wajib dicentang.',
            'is_confirmed.accepted' => 'Konfirmasi data wajib dicentang.',
        ]);

        if ($request->hasFile('institution_photo')) {
            $validated['institution_photo'] = $request
                ->file('institution_photo')
                ->store('book-recipient-applications', 'public');
        }
	
    	$validated['user_id'] = $request->user()->id;
        $validated['status'] = 'pending';

        $application = BookRecipientApplication::create($validated);

        $application->load('book');

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan penerima buku berhasil dikirim.',
            'data' => $application,
        ], 201);
    }

    public function show(Request $request, $id)
{
    $application = BookRecipientApplication::with('book')
        ->where('user_id', $request->user()->id)
        ->findOrFail($id);

    return response()->json([
        'success' => true,
        'data' => $application,
    ]);
}

	public function myApplications(Request $request)
{
    $applications = BookRecipientApplication::with('book')
        ->where('user_id', $request->user()->id)
        ->latest()
        ->get();

    return response()->json([
        'success' => true,
        'data' => $applications,
    ]);
}

}