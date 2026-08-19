<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hadits extends Model
{
    protected $primaryKey = 'id';
    public $timestamps = false;

    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'kitab',
        'arab',
        'terjemah',
    ];

    public function setHaditsTable(string $tableName): self
    {
        $this->setTable($tableName);
        return $this;
    }
}