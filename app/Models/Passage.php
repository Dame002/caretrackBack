<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passage extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'date_arrivee',
        'statut',
        'triage_couleur',
        'date_sortie',
        'motif_sortie'
    ];

    protected $casts = [
        'date_arrivee' => 'datetime',
        'date_sortie' => 'datetime',
    ];

    // Un passage appartient à un patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Un passage a un triage
    public function triage()
    {
        return $this->hasOne(Triage::class);
    }

    // Un passage a plusieurs constantes
    public function constantes()
    {
        return $this->hasMany(Constante::class);
    }

    // Un passage a plusieurs consultations
    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}