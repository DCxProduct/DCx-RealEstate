<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;
    protected $table = 'wishlist';
    protected $fillable = ['user_id', 'ip_address', 'property_id','type'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function rental()
    {
        return $this->belongsTo(OtherRental::class, 'property_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
