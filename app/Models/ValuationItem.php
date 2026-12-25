<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

abstract class ValuationItem extends Model
{
    use SoftDeletes;

    protected $guarded = [];
    protected $casts = [
        'data' => 'array', 'published_data' => 'array', 'version' => 'integer',
        'reviewed_at' => 'datetime', 'published_at' => 'datetime',
    ];

    public function import()
    {
        return $this->belongsTo(ValuationImport::class, 'import_id');
    }
}
