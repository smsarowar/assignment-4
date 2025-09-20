<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrlModel extends Model
{
    protected $fillable=[  'user_id', 'original_url', 'short_code', 'visits'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getShortUrlAttribute()
    {
        return url($this->short_code);
    }
}
