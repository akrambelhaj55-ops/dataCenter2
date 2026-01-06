<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'location',
        'specifications',
        'status', 
    ];
    public function category()
{
    return $this->belongsTo(Category::class);
}

public function reservations()
{
    return $this->hasMany(Reservation::class);
}

public function maintenances()
{
    return $this->hasMany(Maintenance::class);
}
} 
