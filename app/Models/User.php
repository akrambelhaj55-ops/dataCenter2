<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Autoriser le remplissage des colonnes définies dans votre structure [cite: 45, 49, 50]
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relation : Un utilisateur effectue plusieurs réservations [cite: 102]
    public function reservations()
    {
        return $this->hasMany(\App\Models\Reservation::class);
    }

    // Relation : Un utilisateur peut avoir plusieurs logs d'activité [cite: 104]
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}