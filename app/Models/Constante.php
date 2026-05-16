<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Constante extends Model
{
    use HasFactory;

    protected $fillable = [
        'passage_id',
        'tension',
        'temperature',
        'saturation',
        'pouls',
        'glycemie',
        'date_mesure'
    ];

    protected $casts = [
        'date_mesure' => 'datetime',
        'temperature' => 'decimal:1',
        'glycemie' => 'decimal:2',
    ];

    // Une constante appartient à un passage
    public function passage()
    {
        return $this->belongsTo(Passage::class);
    }
}