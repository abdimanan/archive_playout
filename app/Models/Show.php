<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Show extends Model
{
    protected $fillable = [
        'title', 'description', 'genre', 'rating',
    ];

    protected $appends = ['total_episodes'];

    public function episodes()
    {
        return $this->hasMany(Series::class);
    }

    /**
     * Get the total_episodes dynamically by counting episodes.
     */
    protected function totalEpisodes(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->episodes()->count()
        );
    }
}

