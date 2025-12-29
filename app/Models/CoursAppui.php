<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoursAppui extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'formateur_id',
        'titre',
        'matiere',
        'niveau',
        'classe_cible',
        'description',
        'type_cours',
        'tarif_indicatif',
        'zone_intervention',
        'image',
        'status',
        'motif_rejet',
        'validated_by',
        'validated_at',
        'is_featured',
        'featured_until',
        'vues',
        'nombre_inscriptions',
    ];

    protected $casts = [
        'type_cours' => 'array',
        'validated_at' => 'datetime',
        'is_featured' => 'boolean',
        'featured_until' => 'datetime',
    ];

    public function formateur()
    {
        return $this->belongsTo(Formateur::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    public function demandesMiseEnAvant()
    {
        return $this->hasMany(DemandeMiseEnAvant::class);
    }

    public function avis()
    {
        return $this->morphMany(Avis::class, 'avisable');
    }

    public function incrementVues()
    {
        $this->increment('vues');
    }
}
