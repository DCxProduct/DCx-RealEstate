<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherRental extends Model
{
    use HasFactory;
    protected $table = 'other_rentals';
    public function incrementView()
    {
        if (auth()->check() && auth()->id() === $this->user_id) {
            return; // Don't count views for the owner
        }
        $sessionKey = 'viewed_rental_' . $this->id;
        if (!session()->has($sessionKey)) {
            $this->increment('views');
            session()->put($sessionKey, true);
        }
    }

    public function incrementImpression()
    {
        $sessionKey = 'impressed_rental_' . $this->id;
        if (!session()->has($sessionKey)) {
            $this->increment('impressions');
            session()->put($sessionKey, true);
        }
    }
    public function province()
    {
        return $this->belongsTo(Province::class, 'province', 'code');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district', 'code');
    }

    public function commune()
    {
        return $this->belongsTo(Commune::class, 'commune', 'code');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village', 'code');
    }
}
