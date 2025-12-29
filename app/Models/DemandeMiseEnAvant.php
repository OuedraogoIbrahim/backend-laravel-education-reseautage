<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DemandeMiseEnAvant extends Model
{
    use HasFactory;

    protected $table = 'demandes_mise_en_avant';

    protected $fillable = [
        'demandeur_type',
        'demandeur_id',
        'type_mise_en_avant',
        'cours_appui_id',
        'formation_id',
        'duree_jours',
        'justification',
        'status',
        'traite_par',
        'motif_rejet',
        'date_debut',
        'date_fin',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
    ];

    public function coursAppui()
    {
        return $this->belongsTo(CoursAppui::class);
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    public function traiteur()
    {
        return $this->belongsTo(User::class, 'traite_par');
    }
}
