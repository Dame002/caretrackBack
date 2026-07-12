<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_dossier',
        'nom',
        'prenom',
        'date_naissance',
        'telephone',
        'contact_urgence',
        'antecedents'
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    // Un patient a plusieurs passages
    public function passages()
    {
        return $this->hasMany(Passage::class);
    }

    public function edits()
{
    return $this->hasMany(PatientEdit::class)->latest();
}
}
