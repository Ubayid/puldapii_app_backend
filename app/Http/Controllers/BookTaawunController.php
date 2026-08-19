<?php

namespace App\Http\Controllers;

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
        ])->latest();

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

        $taawuns = $query->paginate($perPage)->withQueryString();

        $bankAccount = BookTaawunBankAccount::where('is_active', true)
    		->latest()
    		->first();

    	return view('admin.book-taawuns.index', compact(
        	'taawuns',
        	'bankAccount'
    	));
    }

    public function create()
    {
        $books = Book::where('status', 'active')
            ->orderBy('title')
            ->get();

        return view('admin.book-taawuns.create', compact('books'));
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

        BookTaawun::create($validated);

        return redirect()
            ->route('admin.book-taawuns.index')
            ->with('success', 'Data taawun berhasil ditambahkan.');
    }

    public function show($id)
    {
        $taawun = BookTaawun::with([
            'book.category',
            'user',
            'verifier',
        ])->findOrFail($id);

        return view('admin.book-taawuns.show', compact('taawun'));
    }

    public function edit($id)
    {
        $taawun = BookTaawun::with([
            'book.category',
            'user',
            'verifier',
        ])->findOrFail($id);

        $books = Book::orderBy('title')->get();

        return view('admin.book-taawuns.edit', compact('taawun', 'books'));
    }

    public function update(Request $request, $id)
    {
        $taawun = BookTaawun::with('book')->findOrFail($id);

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
            $oldBook = $taawun->book;
            $oldStatus = $taawun->status;
            $oldAmount = $taawun->amount;

            if ($oldStatus === BookTaawun::STATUS_APPROVED && $oldBook) {
                $oldQuantity = $this->calculateAddedQuantity($oldAmount, $oldBook);
                $this->subtractCollectedQuantity($oldBook, $oldQuantity);
            }

            unset($validated['remove_payment_proof']);

            $paymentProof = $taawun->payment_proof;

            if ($request->boolean('remove_payment_proof')) {
                if ($paymentProof) {
                    Storage::disk('public')->delete($paymentProof);
                }

                $paymentProof = null;
            }

            if ($request->hasFile('payment_proof')) {
                if ($paymentProof) {
                    Storage::disk('public')->delete($paymentProof);
                }

                $paymentProof = $request->file('payment_proof')
                    ->store('book-taawuns/payment-proofs', 'public');
            }

            $validated['payment_proof'] = $paymentProof;

            if ($paymentProof) {
                $validated['status'] = BookTaawun::STATUS_APPROVED;
                $validated['verified_by'] = Auth::id();
                $validated['verified_at'] = now();
                $validated['rejection_reason'] = null;
            } else {
                $validated['status'] = BookTaawun::STATUS_PENDING;
                $validated['verified_by'] = null;
                $validated['verified_at'] = null;
                $validated['rejection_reason'] = null;
            }

            $taawun->update($validated);

            if ($taawun->status === BookTaawun::STATUS_APPROVED) {
                $newBook = Book::findOrFail($taawun->book_id);
                $newQuantity = $this->calculateAddedQuantity($taawun->amount, $newBook);

                $this->addCollectedQuantity($newBook, $newQuantity);
            }
        });

        return redirect()
            ->route('admin.book-taawuns.show', $taawun->id)
            ->with('success', 'Data taawun berhasil diperbarui.');
    }

    public function cancel($id)
    {
        $taawun = BookTaawun::with('book')->findOrFail($id);

        if ($taawun->status === BookTaawun::STATUS_CANCELLED) {
            return redirect()
                ->back()
                ->with('error', 'Taawun sudah dibatalkan.');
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

        return redirect()
            ->route('admin.book-taawuns.show', $taawun->id)
            ->with('success', 'Taawun berhasil dibatalkan.');
    }

    public function destroy($id)
    {
        $taawun = BookTaawun::findOrFail($id);

        if ($taawun->status === BookTaawun::STATUS_APPROVED) {
            return redirect()
                ->back()
                ->with('error', 'Taawun yang sudah approved tidak boleh dihapus. Batalkan dulu jika ingin menghapus.');
        }

        if ($taawun->payment_proof) {
            Storage::disk('public')->delete($taawun->payment_proof);
        }

        $taawun->delete();

        return redirect()
            ->route('admin.book-taawuns.index')
            ->with('success', 'Data taawun berhasil dihapus.');
    }

    public function approve($id)
    {
        $taawun = BookTaawun::with('book')->findOrFail($id);

        if (!$taawun->payment_proof) {
            return redirect()
                ->back()
                ->with('error', 'Taawun belum bisa approved karena belum ada bukti pembayaran.');
        }

        if ($taawun->status === BookTaawun::STATUS_APPROVED) {
            return redirect()
                ->back()
                ->with('error', 'Taawun sudah approved.');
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

        return redirect()
            ->route('admin.book-taawuns.show', $taawun->id)
            ->with('success', 'Taawun berhasil approved.');
    }

    public function reject()
    {
        return redirect()
            ->back()
            ->with('error', 'Fitur reject sudah tidak digunakan. Gunakan cancel.');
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

	public function storeBankAccount(Request $request)
{
    $validated = $request->validate([
        'bank_name' => ['required', 'string', 'max:100'],
        'account_number' => ['required', 'string', 'max:100'],
        'account_name' => ['required', 'string', 'max:150'],
    ]);

    DB::transaction(function () use ($validated) {
        $activeBankAccount = BookTaawunBankAccount::where('is_active', true)->first();

        BookTaawunBankAccount::query()->update([
            'is_active' => false,
        ]);

        if ($activeBankAccount) {
            $activeBankAccount->update([
                'bank_name' => $validated['bank_name'],
                'account_number' => $validated['account_number'],
                'account_name' => $validated['account_name'],
                'is_active' => true,
            ]);
        } else {
            BookTaawunBankAccount::create([
                'bank_name' => $validated['bank_name'],
                'account_number' => $validated['account_number'],
                'account_name' => $validated['account_name'],
                'is_active' => true,
            ]);
        }
    });

    return redirect()
        ->route('admin.book-taawuns.index')
        ->with('success', 'Rekening tujuan transfer berhasil disimpan dan diaktifkan.');
}
}