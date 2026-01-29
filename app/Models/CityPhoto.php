<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CityPhoto extends Model
{
    protected $fillable = ['city_id', 'photo', 'caption'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
