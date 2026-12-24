<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tier extends Model
{
    protected $guarded = [];

    public function isQuota(): bool { return $this->kind === 'quota'; }

    public function event() { return $this->belongsTo(Event::class); }
    public function seats() { return $this->hasMany(Seat::class); }
}
