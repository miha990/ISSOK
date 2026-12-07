<?php

namespace App\Models;

use App\Enums\TrailDifficultyEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trail extends Model
{
    protected $fillable = [
        'name',
        'description',
        'difficulty',
        'recommended_equipment',
        'mountain_id',
    ];

    protected function casts(): array
    {
        return [
            'difficulty' => TrailDifficultyEnum::class,
        ];
    }

    public function mountain(): BelongsTo
    {
        return $this->belongsTo(Mountain::class);
    }
}
