<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class UstadzRole extends Model
{
    protected $table = 'ustadz_roles';

    protected $fillable = ['slug', 'name'];

    public function ustadz(): BelongsToMany
    {
        return $this->belongsToMany(
            Ustadz::class,
            'ustadz_role_users',   // pivot
            'ustadz_role_id',      // FK pivot yang mengarah ke ustadz_roles
            'ustadz_id'            // FK pivot yang mengarah ke ustadz
        )->withPivot(['is_available'])->withTimestamps();
    }
}
