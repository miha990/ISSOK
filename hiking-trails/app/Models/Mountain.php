<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mountain extends Model
{
    protected $fillable = [
        'name',
    ];

    public function trails(): HasMany
    {
        return $this->hasMany(Trail::class);
    }
}
