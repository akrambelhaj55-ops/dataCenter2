<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'model_type', 'model_id', 'ip_address'];

    // Relation : Un log appartient à un utilisateur (peut être nul si c'est une action système) [cite: 94]
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}