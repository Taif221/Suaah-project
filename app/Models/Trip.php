<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Trip extends Model
{
    use HasFactory;

    // الحقول القابلة للتعبئة الجماعية
    protected $fillable = [
        'sulg',
        'title',
        'description',
        'price',
        'location',
        'image',
        'destination_id',
        'category',
        'type'
    ];

    // علاقة: الرحلة لها عدة طلبات
    public function requests()
    {
        return $this->hasMany(TripRequest::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }


    protected static function booted(): void
    {
        static::creating(function (Trip $trip) {
            if (empty($trip->slug)) {
                $base = Str::slug($trip->title);
                $slug = $base;
                $i = 1;

                // تأكيد الفريدة
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $trip->slug = $slug;
            }
        });
    }


}
