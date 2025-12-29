<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Formateur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialites',
        'experience_years',
        'diplomes',
        'disponibilites',
        'type_cours',
        'note_moyenne',
        'nombre_avis',
        'is_featured',
        'featured_until',
    ];

    protected $casts = [
        'specialites' => 'array',
        'diplomes' => 'array',
        'type_cours' => 'array',
        'note_moyenne' => 'float',
        'is_featured' => 'boolean',
        'featured_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coursAppuis()
    {
        return $this->hasMany(CoursAppui::class);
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
