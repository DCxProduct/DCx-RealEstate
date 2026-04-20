<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',  // The code for the commune
        'name_en',  // The name of the commune
        'name_km',  // The name of the commune
        'district_code',  // The district the commune belongs to (foreign key)
    ];
}
