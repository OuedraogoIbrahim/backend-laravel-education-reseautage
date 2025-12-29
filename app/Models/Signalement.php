<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Signalement extends Model
{
    use HasFactory;

    protected $fillable = [
        'signaleur_id',
        'signale_type',
        'signale_id',
        'motif',
        'description',
        'status',
        'traite_par',
        'action_prise',
    ];

    public function signaleur()
    {
        return $this->belongsTo(User::class, 'signaleur_id');
    }

    public function traiteur()
    {
        return $this->belongsTo(User::class, 'traite_par');
    }
}
