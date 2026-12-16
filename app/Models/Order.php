<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = ['expires_at' => 'datetime', 'paid_at' => 'datetime'];

    // URL pesanan memakai kode (TKT-...), bukan id berurutan, supaya tidak bisa ditebak
    public function getRouteKeyName(): string { return 'code'; }

    public function user() { return $this->belongsTo(User::class); }
    public function event() { return $this->belongsTo(Event::class); }
    public function seats() { return $this->hasMany(Seat::class)->orderBy('row')->orderBy('number'); }
}
