<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'passage_id',
        'user_id',
        'examen_clinique',
        'diagnostic',
        'prescription',
        'decision_sortie'
    ];

    // Une consultation appartient à un passage
    public function passage()
    {
        return $this->belongsTo(Passage::class);
    }

    // Une consultation appartient à un médecin
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}