<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Triage extends Model
{
    use HasFactory;

    protected $fillable = [
        'passage_id',
        'user_id',
        'couleur',
        'symptomes',
        'date_triage'
    ];

    protected $casts = [
        'date_triage' => 'datetime',
    ];

    // Un triage appartient à un passage
    public function passage()
    {
        return $this->belongsTo(Passage::class);
    }

    // Un triage appartient à un utilisateur (infirmier)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}