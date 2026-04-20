<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;
     protected $fillable = [
        'code',  // The code for the district
        'name_en',  // The name of the district
        'name_km',  // The name of the district
        'province_code',  // The province the district belongs to (foreign key)
    ];
}
