<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Formation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'formateur_id',
        'structure_id',
        'titre',
        'domaine',
        'description',
        'objectifs',
        'prerequis',
        'programme',
        'niveau',
        'type_formation',
        'duree',
        'periode',
        'lieu',
        'tarif_indicatif',
        'certificat_delivre',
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
        'certificat_delivre' => 'boolean',
        'validated_at' => 'datetime',
        'is_featured' => 'boolean',
        'featured_until' => 'datetime',
    ];

    public function formateur()
    {
        return $this->belongsTo(Formateur::class);
    }

    public function structure()
    {
        return $this->belongsTo(Structure::class);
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
