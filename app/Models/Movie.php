<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title', 'description', 'genre', 'year', 'duration', 'rating', 'country',
    ];

    protected $appends = ['channel_id'];

    public function channelContents()
    {
        return $this->morphMany(ChannelContent::class, 'content');
    }

    /**
     * Get the channel_id dynamically from channel_contents.
     */
    protected function channelId(): Attribute
    {
        return Attribute::make(
            get: function () {
                $channelContent = $this->channelContents()->first();

                return $channelContent ? $channelContent->channel_id : null;
            }
        );
    }
}
