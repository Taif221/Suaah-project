<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
     use HasFactory;
   protected $fillable = [
        'slug','name_ar','name_en','intro_ar','intro_en',
        'hero_image','lat','lng'
    ];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }
}
