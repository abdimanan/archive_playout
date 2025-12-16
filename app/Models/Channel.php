<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Channel extends Model
{
    protected $fillable = ['name', 'type', 'genres', 'active'];

    protected $casts = [
        'type' => 'array',
        'genres' => 'array',
    ];

    protected $appends = ['contents_count'];

    public function contents()
    {
        return $this->hasMany(ChannelContent::class);
    }

    /**
     * Get the contents_count dynamically by counting contents.
     */
    protected function contentsCount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->contents()->count()
        );
    }
}
