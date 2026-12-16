<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueueEntry extends Model
{
    protected $guarded = [];

    protected $casts = ['selection' => 'array', 'ready_at' => 'datetime'];

    public function event() { return $this->belongsTo(Event::class); }
    public function order() { return $this->belongsTo(Order::class); }
}
