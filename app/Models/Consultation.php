<?php

namespace App\Models;

use App\Models\User;
use App\Models\Ustadz;
use App\Models\Expertise;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ustadz_id',
        'expertise_id',
        'title',
        'question',
        'answer',
        'answered_at',
        'status',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ustadz()
    {
        return $this->belongsTo(Ustadz::class, 'ustadz_id');
    }

    public function expertise()
    {
        return $this->belongsTo(Expertise::class);
    }
}