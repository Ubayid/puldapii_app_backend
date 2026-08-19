<?php

namespace App\Models;

use App\Models\Ustadz;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Expertise extends Model
{
    protected $fillable = ['name'];

    public function ustadz(): BelongsToMany
    {
        return $this->belongsToMany(
            Ustadz::class,
            'expertise_ustadz',
            'expertise_id',
            'ustadz_id'
        );
    }
}