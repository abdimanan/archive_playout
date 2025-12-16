<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Series extends Model
{
    protected $fillable = [
        'show_id', 'season', 'episode', 'duration',
    ];

    public function show()
    {
        return $this->belongsTo(Show::class);
    }

    public function channelContents()
    {
        return $this->morphMany(ChannelContent::class, 'content');
    }
}
