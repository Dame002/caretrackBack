<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'capacite_boxes'
    ];

    // Un service a plusieurs utilisateurs
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Un service a plusieurs passages
    public function passages()
    {
        return $this->hasMany(Passage::class);
    }
}
