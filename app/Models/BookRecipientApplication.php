<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookRecipientApplication extends Model
{
    use HasFactory;

    protected $fillable = [
    	'user_id',
        'book_id',
        'institution_name',
        'responsible_name',
        'whatsapp_number',
        'address',
        'city',
        'province',
        'institution_type',
        'requested_quantity',
        'people_count',
        'reason',
        'institution_photo',
        'is_confirmed',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'book_id' => 'integer',
        'requested_quantity' => 'integer',
        'people_count' => 'integer',
        'is_confirmed' => 'boolean',
    ];

    protected $appends = [
        'institution_photo_url',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

	public function user()
	{
    	return $this->belongsTo(User::class);
	}	

    public function getInstitutionPhotoUrlAttribute()
    {
        if (!$this->institution_photo) {
            return null;
        }

        return url('/files/' . $this->institution_photo);
    }
}