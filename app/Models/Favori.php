<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Favori extends Model
{
    use HasFactory;

    protected $fillable = [
        'apprenant_id',
        'favori_type',
        'favori_id',
    ];

    public function apprenant()
    {
        return $this->belongsTo(Apprenant::class);
    }
}
