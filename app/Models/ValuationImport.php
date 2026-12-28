<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValuationImport extends Model
{
    protected $guarded = [];
    protected $casts = ['staged_data' => 'array', 'summary' => 'array', 'metadata' => 'array', 'committed_at' => 'datetime'];
}
