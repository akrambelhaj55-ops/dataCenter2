<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // Indique que l'ID est un UUID si tu as utilisé $table->uuid('id') dans ta migration
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['type', 'data', 'read_at'];

    // Relation : Une notification appartient à un utilisateur (ou n'importe quel modèle "notifiable")
    public function notifiable()
    {
        return $this->morphTo();
    }
}