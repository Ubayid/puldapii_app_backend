<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Dakwah;
use App\Models\UstadzRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ustadz extends Model
{
    use HasFactory;
    // karena nama tabel kamu "ustadz" (bukan "ustadzs")
    protected $table = 'ustadz';

     protected $fillable = [
     	'user_id',
        'code',
        'name',
        'title',
        'gender',
        'birth_place',
        'birth_date',
        'contact_number',
        'email',
        'address',
        'village',
        'district',
        'city',
        'main_theme',
        'languages',
        'status',
        'mosque_reference',
        'admin_note',
        'image',
        'related_videos',
    ];

    protected $casts = [
        'birth_date' => 'datetime:Y-m-d',
        'availability' => 'integer',
    ];

    protected $appends = ['age'];

    public function getAgeAttribute()
    {
        if (!$this->birth_date) return null;

        // Carbon instance karena sudah di-cast
        return $this->birth_date->age;
    }

    public function dakwah(): HasMany
    {
        // (related, foreignKey on dakwah, localKey on ustadz)
        return $this->hasMany(Dakwah::class, 'ustadz_code', 'code');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            UstadzRole::class,
            'ustadz_role_users', // pivot
            'ustadz_id',         // FK pivot ke ustadz
            'ustadz_role_id'     // FK pivot ke ustadz_roles
        )->withPivot(['is_available'])->withTimestamps();
    }

	public function expertises(): BelongsToMany
{
    return $this->belongsToMany(
        Expertise::class,
        'expertise_ustadz',
        'ustadz_id',
        'expertise_id'
    );
}

	public function user()
{
    return $this->belongsTo(\App\Models\User::class, 'user_id');
}

public function consultations(): HasMany
{
    return $this->hasMany(\App\Models\Consultation::class, 'ustadz_id');
}
}
