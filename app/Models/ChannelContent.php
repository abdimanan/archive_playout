<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChannelContent extends Model
{
    protected $fillable = [
        'channel_id','content_type','content_id','priority'
    ];

    public function channel()
    {
        return $this->belongsTo(Channel::class);
    }

    // Polymorphic style (manual)
    public function content()
    {
        return $this->morphTo(null, 'content_type', 'content_id');
    }
}

