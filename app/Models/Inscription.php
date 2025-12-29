<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_inscription',
        'cours_appui_id',
        'formation_id',
        'apprenant_id',
        'formateur_id',
        'structure_id',
        'date_inscription',
        'message_apprenant',
        'status',
        'reponse_formateur',
        'motif_refus',
        'date_reponse',
        'date_terminee',
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
        'date_reponse' => 'datetime',
        'date_terminee' => 'datetime',
    ];

    public function apprenant()
    {
        return $this->belongsTo(Apprenant::class);
    }

    public function formateur()
    {
        return $this->belongsTo(Formateur::class);
    }

    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }

    public function coursAppui()
    {
        return $this->belongsTo(CoursAppui::class);
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function avis()
    {
        return $this->hasOne(Avis::class);
    }
}
