<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    public function resource()
{
    return $this->belongsTo(Resource::class);
}
}
