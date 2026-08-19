<?php

namespace App\Models;

use App\Models\Dakwah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DakwahTag extends Model
{
    protected $table = 'dakwah_tags';
    protected $fillable = ['name', 'slug'];

    public function dakwahs(): BelongsToMany
    {
        return $this->belongsToMany(Dakwah::class, 'dakwah_tags_pivot', 'tag_id', 'dakwah_id');
    }
}
