<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'apprenant_id',
        'avisable_type',
        'avisable_id',
        'note',
        'commentaire',
    ];

    protected $casts = [
        'note' => 'integer',
    ];

    public function apprenant()
    {
        return $this->belongsTo(Apprenant::class);
    }

    // Relation polymorphique - l'avis peut être pour un CoursAppui ou une Formation
    public function avisable()
    {
        return $this->morphTo();
    }
}
