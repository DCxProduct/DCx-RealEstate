<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',  // The code for the village
        'name_en',  // The name of the village
        'name_km',  // The name of the village
        'commune_code',  // The commune the village belongs to (foreign key)
    ];
}
