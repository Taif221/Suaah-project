<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id','name_ar','name_en','category',
        'price_per_night','currency','description_ar','description_en'
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
