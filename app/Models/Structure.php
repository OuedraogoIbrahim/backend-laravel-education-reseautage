<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Structure extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom_structure',
        'type_structure',
        'numero_agrement',
        'annee_creation',
        'domaines',
        'nombre_formateurs',
        'equipements',
        'note_moyenne',
        'nombre_avis',
        'is_featured',
        'featured_until',
    ];

    protected $casts = [
        'domaines' => 'array',
        'equipements' => 'array',
        'note_moyenne' => 'float',
        'is_featured' => 'boolean',
        'featured_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }
}
