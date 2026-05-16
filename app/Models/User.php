<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
        'service_id',
        'actif'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'actif' => 'boolean',
    ];

    // Un utilisateur appartient à un service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Un utilisateur a plusieurs triages
    public function triages()
    {
        return $this->hasMany(Triage::class);
    }

    // Un utilisateur a plusieurs consultations
    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}