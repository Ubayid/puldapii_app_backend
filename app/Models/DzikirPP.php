<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DzikirPP extends Model
{
     protected $table = 'dzikir_pp';
    protected $primaryKey = 'id_dzikir_pp';
    public $timestamps = false;

    protected $fillable = [
        'user',
        'slug',
        'title',
        'arabic',
        'arti',
        'penjelasan',
        'waktu',
    ];
}
