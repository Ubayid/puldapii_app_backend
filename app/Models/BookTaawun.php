<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class BookTaawun extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'book_id',
        'user_id',
        'invoice_number',
        'amount',
        'donor_name',
        'donor_whatsapp',
        'donor_email',
        'is_anonymous',
        'payment_proof',
        'payment_proof_uploaded_at',
        'status',
        'verified_by',
        'verified_at',
        'admin_note',
    ];

    protected $casts = [
        'amount' => 'integer',
        'is_anonymous' => 'boolean',
        'payment_proof_uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    protected $appends = [
        'payment_proof_url',
    ];

    protected static function booted(): void
    {
        static::creating(function ($taawun) {
            if (empty($taawun->invoice_number)) {
                $taawun->invoice_number = self::generateInvoiceNumber();
            }

            if (empty($taawun->status)) {
                $taawun->status = self::STATUS_PENDING;
            }
        });
    }

    public static function generateInvoiceNumber(): string
    {
        do {
            $invoice = 'TWB-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (self::where('invoice_number', $invoice)->exists());

        return $invoice;
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (!$this->payment_proof) {
            return null;
        }

        return asset('storage/' . $this->payment_proof);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}