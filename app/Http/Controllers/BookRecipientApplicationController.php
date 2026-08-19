<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookRecipientApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookRecipientApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = BookRecipientApplication::with('book')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->book_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('institution_name', 'like', "%{$search}%")
                    ->orWhere('responsible_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp_number', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('province', 'like', "%{$search}%")
                    ->orWhere('institution_type', 'like', "%{$search}%");
            });
        }

        $applications = $query->paginate(10)->withQueryString();

        $books = Book::orderBy('title')->get();

        $statuses = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'processed' => 'Diproses',
            'completed' => 'Selesai',
        ];

        return view('admin.book-recipient-applications.index', compact(
            'applications',
            'books',
            'statuses'
        ));
    }

    public function create()
    {
        $books = Book::orderBy('title')->get();

        $institutionTypes = [
            'Masjid',
            'Pesantren',
            'Sekolah',
            'Komunitas',
            'Majelis Taklim',
            'TPA / TPQ',
            'Lainnya',
        ];

        return view('admin.book-recipient-applications.create', compact(
            'books',
            'institutionTypes'
        ));
    }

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

            'is_confirmed' => ['nullable', 'boolean'],

            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'approved',
                    'rejected',
                    'processed',
                    'completed',
                ]),
            ],

            'admin_note' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('institution_photo')) {
            $validated['institution_photo'] = $request
                ->file('institution_photo')
                ->store('book-recipient-applications', 'public');
        }

        $validated['is_confirmed'] = $request->boolean('is_confirmed');

        DB::transaction(function () use ($validated) {
            $application = BookRecipientApplication::create($validated);

            if ($this->isCountedStatus($application->status)) {
                Book::where('id', $application->book_id)
                    ->increment('collected_quantity', (int) $application->requested_quantity);
            }
        });

        return redirect()
            ->route('admin.book-recipient-applications.index')
            ->with('success', 'Pengajuan penerima buku berhasil ditambahkan.');
    }

    public function show(BookRecipientApplication $bookRecipientApplication)
    {
        $bookRecipientApplication->load('book');

        return view('admin.book-recipient-applications.show', [
            'application' => $bookRecipientApplication,
        ]);
    }

    public function edit(BookRecipientApplication $bookRecipientApplication)
    {
        $books = Book::orderBy('title')->get();

        $institutionTypes = [
            'Masjid',
            'Pesantren',
            'Sekolah',
            'Komunitas',
            'Majelis Taklim',
            'TPA / TPQ',
            'Lainnya',
        ];

        $statuses = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'processed' => 'Diproses',
            'completed' => 'Selesai',
        ];

        return view('admin.book-recipient-applications.edit', [
            'application' => $bookRecipientApplication,
            'books' => $books,
            'institutionTypes' => $institutionTypes,
            'statuses' => $statuses,
        ]);
    }

    public function update(Request $request, BookRecipientApplication $bookRecipientApplication)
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

            'is_confirmed' => ['nullable', 'boolean'],

            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'approved',
                    'rejected',
                    'processed',
                    'completed',
                ]),
            ],

            'admin_note' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $bookRecipientApplication, &$validated) {
            $oldStatus = $bookRecipientApplication->status;
            $oldBookId = $bookRecipientApplication->book_id;
            $oldQuantity = (int) $bookRecipientApplication->requested_quantity;

            if ($request->hasFile('institution_photo')) {
                if (
                    $bookRecipientApplication->institution_photo &&
                    Storage::disk('public')->exists($bookRecipientApplication->institution_photo)
                ) {
                    Storage::disk('public')->delete($bookRecipientApplication->institution_photo);
                }

                $validated['institution_photo'] = $request
                    ->file('institution_photo')
                    ->store('book-recipient-applications', 'public');
            }

            $validated['is_confirmed'] = $request->boolean('is_confirmed');

            $bookRecipientApplication->update($validated);

            $newStatus = $bookRecipientApplication->status;
            $newBookId = $bookRecipientApplication->book_id;
            $newQuantity = (int) $bookRecipientApplication->requested_quantity;

            $this->syncBookCollectedQuantity(
                $oldStatus,
                $newStatus,
                $oldBookId,
                $newBookId,
                $oldQuantity,
                $newQuantity
            );
        });

        return redirect()
            ->route('admin.book-recipient-applications.index')
            ->with('success', 'Pengajuan penerima buku berhasil diperbarui.');
    }

    public function destroy(BookRecipientApplication $bookRecipientApplication)
    {
        DB::transaction(function () use ($bookRecipientApplication) {
            if ($this->isCountedStatus($bookRecipientApplication->status)) {
                $this->decreaseBookCollectedQuantity(
                    $bookRecipientApplication->book_id,
                    (int) $bookRecipientApplication->requested_quantity
                );
            }

            if (
                $bookRecipientApplication->institution_photo &&
                Storage::disk('public')->exists($bookRecipientApplication->institution_photo)
            ) {
                Storage::disk('public')->delete($bookRecipientApplication->institution_photo);
            }

            $bookRecipientApplication->delete();
        });

        return redirect()
            ->route('admin.book-recipient-applications.index')
            ->with('success', 'Pengajuan penerima buku berhasil dihapus.');
    }

    public function updateStatus(Request $request, BookRecipientApplication $bookRecipientApplication)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'approved',
                    'rejected',
                    'processed',
                    'completed',
                ]),
            ],
            'admin_note' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($bookRecipientApplication, $validated) {
            $oldStatus = $bookRecipientApplication->status;
            $oldBookId = $bookRecipientApplication->book_id;
            $oldQuantity = (int) $bookRecipientApplication->requested_quantity;

            $bookRecipientApplication->update($validated);

            $newStatus = $bookRecipientApplication->status;
            $newBookId = $bookRecipientApplication->book_id;
            $newQuantity = (int) $bookRecipientApplication->requested_quantity;

            $this->syncBookCollectedQuantity(
                $oldStatus,
                $newStatus,
                $oldBookId,
                $newBookId,
                $oldQuantity,
                $newQuantity
            );
        });

        return redirect()
            ->back()
            ->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    private function isCountedStatus(?string $status): bool
    {
        return in_array($status, ['approved', 'processed', 'completed'], true);
    }

    private function syncBookCollectedQuantity(
        ?string $oldStatus,
        ?string $newStatus,
        int $oldBookId,
        int $newBookId,
        int $oldQuantity,
        int $newQuantity
    ): void {
        $oldCounted = $this->isCountedStatus($oldStatus);
        $newCounted = $this->isCountedStatus($newStatus);

        if (!$oldCounted && $newCounted) {
            Book::where('id', $newBookId)->increment('collected_quantity', $newQuantity);
            return;
        }

        if ($oldCounted && !$newCounted) {
            $this->decreaseBookCollectedQuantity($oldBookId, $oldQuantity);
            return;
        }

        if ($oldCounted && $newCounted) {
            if ((int) $oldBookId === (int) $newBookId) {
                $difference = $newQuantity - $oldQuantity;

                if ($difference > 0) {
                    Book::where('id', $newBookId)->increment('collected_quantity', $difference);
                }

                if ($difference < 0) {
                    $this->decreaseBookCollectedQuantity($newBookId, abs($difference));
                }

                return;
            }

            $this->decreaseBookCollectedQuantity($oldBookId, $oldQuantity);

            Book::where('id', $newBookId)->increment('collected_quantity', $newQuantity);
        }
    }

    private function decreaseBookCollectedQuantity(int $bookId, int $quantity): void
    {
        $book = Book::find($bookId);

        if (!$book) {
            return;
        }

        $book->update([
            'collected_quantity' => max(0, (int) $book->collected_quantity - $quantity),
        ]);
    }
}