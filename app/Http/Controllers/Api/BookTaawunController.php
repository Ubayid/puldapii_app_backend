<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookTaawun;
use App\Models\BookTaawunBankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookTaawunController extends Controller
{
    public function index(Request $request)
    {
        $query = BookTaawun::with([
            'book.category',
            'user',
            'verifier',
        ])->latest();
    
    	$query->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('donor_name', 'like', "%{$search}%")
                    ->orWhere('donor_whatsapp', 'like', "%{$search}%")
                    ->orWhere('donor_email', 'like', "%{$search}%")
                    ->orWhereHas('book', function ($bookQuery) use ($search) {
                        $bookQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = (int) $request->get('per_page', 10);

        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $taawuns = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data taawun berhasil diambil.',
            'data' => $taawuns,
        ]);
    }

    public function books()
    {
        $books = Book::where('status', 'active')
            ->orderBy('title')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data buku aktif berhasil diambil.',
            'data' => $books,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_whatsapp' => ['required', 'string', 'max:30'],
            'donor_email' => ['nullable', 'email', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        $validated['invoice_number'] = $this->generateInvoiceNumber();
        $validated['user_id'] = Auth::id();
        $validated['status'] = BookTaawun::STATUS_PENDING;
        $validated['payment_proof'] = null;
        $validated['verified_by'] = null;
        $validated['verified_at'] = null;
        $validated['rejection_reason'] = null;

        $taawun = BookTaawun::create($validated);

        $taawun->load([
            'book.category',
            'user',
            'verifier',
        ]);

        $bankAccount = BookTaawunBankAccount::where('is_active', true)
    		->latest()
    		->first();

return response()->json([
    'success' => true,
    'message' => 'Data taawun berhasil ditambahkan.',
    'data' => [
        'taawun' => $taawun,
        'bank_account' => $bankAccount ? [
            'id' => $bankAccount->id,
            'bank_name' => $bankAccount->bank_name,
            'account_number' => $bankAccount->account_number,
            'account_name' => $bankAccount->account_name,
            'is_active' => $bankAccount->is_active,
        ] : null,
    ],
], 201);
    }

    public function show($id)
    {
        $taawun = BookTaawun::with([
            'book.category',
            'user',
            'verifier',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail taawun berhasil diambil.',
            'data' => $taawun,
        ]);
    }

    public function update(Request $request, $id)
{
    $taawun = BookTaawun::with('book')
        ->where('user_id', Auth::id())
        ->findOrFail($id);

    if ($taawun->status === BookTaawun::STATUS_APPROVED) {
        return response()->json([
            'success' => false,
            'message' => 'Taawun yang sudah disetujui tidak bisa diubah.',
        ], 422);
    }

    if ($taawun->status === BookTaawun::STATUS_CANCELLED) {
        return response()->json([
            'success' => false,
            'message' => 'Taawun yang sudah dibatalkan tidak bisa diubah.',
        ], 422);
    }

    $validated = $request->validate([
        'book_id' => ['required', 'exists:books,id'],
        'donor_name' => ['required', 'string', 'max:255'],
        'donor_whatsapp' => ['required', 'string', 'max:30'],
        'donor_email' => ['nullable', 'email', 'max:255'],
        'amount' => ['required', 'integer', 'min:1'],
        'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'remove_payment_proof' => ['nullable', 'boolean'],
    ]);

    DB::transaction(function () use ($request, $taawun, &$validated) {
        unset($validated['remove_payment_proof']);

        $paymentProof = $taawun->payment_proof;

        if ($request->boolean('remove_payment_proof')) {
            if ($paymentProof) {
                Storage::disk('public')->delete($paymentProof);
            }

            $paymentProof = null;
            $validated['payment_proof_uploaded_at'] = null;
        }

        if ($request->hasFile('payment_proof')) {
            if ($paymentProof) {
                Storage::disk('public')->delete($paymentProof);
            }

            $paymentProof = $request->file('payment_proof')
                ->store('book-taawuns/payment-proofs', 'public');

            $validated['payment_proof_uploaded_at'] = now();
        }

        $validated['payment_proof'] = $paymentProof;

        // Penting:
        // Upload bukti transfer TIDAK otomatis approved.
        // Tetap pending sampai admin klik approve.
        $validated['status'] = BookTaawun::STATUS_PENDING;
        $validated['verified_by'] = null;
        $validated['verified_at'] = null;
        $validated['rejection_reason'] = null;

        $taawun->update($validated);
    });

    $taawun = BookTaawun::with([
        'book.category',
        'user',
        'verifier',
    ])->findOrFail($id);

    return response()->json([
        'success' => true,
        'message' => 'Bukti transfer berhasil diunggah. Menunggu verifikasi admin.',
        'data' => $taawun,
    ]);
}

    public function cancel($id)
    {
        $taawun = BookTaawun::with('book')->findOrFail($id);

        if ($taawun->status === BookTaawun::STATUS_CANCELLED) {
            return response()->json([
                'success' => false,
                'message' => 'Taawun sudah dibatalkan.',
            ], 422);
        }

        DB::transaction(function () use ($taawun) {
            if ($taawun->status === BookTaawun::STATUS_APPROVED && $taawun->book) {
                $quantity = $this->calculateAddedQuantity($taawun->amount, $taawun->book);
                $this->subtractCollectedQuantity($taawun->book, $quantity);
            }

            $taawun->update([
                'status' => BookTaawun::STATUS_CANCELLED,
                'verified_by' => null,
                'verified_at' => null,
            ]);
        });

        $taawun->load([
            'book.category',
            'user',
            'verifier',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Taawun berhasil dibatalkan.',
            'data' => $taawun,
        ]);
    }

    public function destroy($id)
    {
        $taawun = BookTaawun::findOrFail($id);

        if ($taawun->status === BookTaawun::STATUS_APPROVED) {
            return response()->json([
                'success' => false,
                'message' => 'Taawun yang sudah approved tidak boleh dihapus. Batalkan dulu jika ingin menghapus.',
            ], 422);
        }

        if ($taawun->payment_proof) {
            Storage::disk('public')->delete($taawun->payment_proof);
        }

        $taawun->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data taawun berhasil dihapus.',
        ]);
    }

    public function approve($id)
    {
        $taawun = BookTaawun::with('book')->findOrFail($id);

        if (!$taawun->payment_proof) {
            return response()->json([
                'success' => false,
                'message' => 'Taawun belum bisa approved karena belum ada bukti pembayaran.',
            ], 422);
        }

        if ($taawun->status === BookTaawun::STATUS_APPROVED) {
            return response()->json([
                'success' => false,
                'message' => 'Taawun sudah approved.',
            ], 422);
        }

        DB::transaction(function () use ($taawun) {
            $taawun->update([
                'status' => BookTaawun::STATUS_APPROVED,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            if ($taawun->book) {
                $quantity = $this->calculateAddedQuantity($taawun->amount, $taawun->book);
                $this->addCollectedQuantity($taawun->book, $quantity);
            }
        });

        $taawun->load([
            'book.category',
            'user',
            'verifier',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Taawun berhasil approved.',
            'data' => $taawun,
        ]);
    }

    public function reject()
    {
        return response()->json([
            'success' => false,
            'message' => 'Fitur reject sudah tidak digunakan. Gunakan cancel.',
        ], 422);
    }

    private function generateInvoiceNumber()
    {
        do {
            $invoiceNumber = 'TB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (BookTaawun::where('invoice_number', $invoiceNumber)->exists());

        return $invoiceNumber;
    }

    private function calculateAddedQuantity($amount, ?Book $book)
    {
        if (!$book || $amount <= 0) {
            return 0;
        }

        $addedQuantity = 1;

        if ($book->print_cost > 0) {
            $addedQuantity = floor($amount / $book->print_cost);

            if ($addedQuantity < 1) {
                $addedQuantity = 1;
            }
        }

        return (int) $addedQuantity;
    }

    private function addCollectedQuantity(Book $book, int $quantity)
    {
        if ($quantity <= 0) {
            return;
        }

        $newCollectedQuantity = (int) $book->collected_quantity + $quantity;

        if ($book->target_quantity > 0 && $newCollectedQuantity > $book->target_quantity) {
            $newCollectedQuantity = $book->target_quantity;
        }

        $book->update([
            'collected_quantity' => $newCollectedQuantity,
        ]);
    }

    private function subtractCollectedQuantity(Book $book, int $quantity)
    {
        if ($quantity <= 0) {
            return;
        }

        $newCollectedQuantity = (int) $book->collected_quantity - $quantity;

        if ($newCollectedQuantity < 0) {
            $newCollectedQuantity = 0;
        }

        $book->update([
            'collected_quantity' => $newCollectedQuantity,
        ]);
    }

	public function bankAccount()
{
    $bankAccount = BookTaawunBankAccount::where('is_active', true)
        ->latest()
        ->first();

    if (!$bankAccount) {
        return response()->json([
            'success' => false,
            'message' => 'Rekening tujuan transfer belum tersedia.',
            'data' => null,
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Rekening tujuan transfer berhasil diambil.',
        'data' => [
            'id' => $bankAccount->id,
            'bank_name' => $bankAccount->bank_name,
            'account_number' => $bankAccount->account_number,
            'account_name' => $bankAccount->account_name,
            'is_active' => $bankAccount->is_active,
        ],
    ]);
}
}