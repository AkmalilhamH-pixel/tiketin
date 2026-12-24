<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];

    protected $casts = ['starts_at' => 'date', 'is_war' => 'boolean', 'has_stage' => 'boolean', 'is_popular' => 'boolean'];

    public function tiers() { return $this->hasMany(Tier::class); }
    public function seats() { return $this->hasMany(Seat::class); }
    public function orders() { return $this->hasMany(Order::class); }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster ? asset($this->poster) : null;
    }

    public function getIconAttribute(): string
    {
        return ['Konser' => '♪', 'Festival' => '✦', 'Seminar' => '▣', 'Workshop' => '✎', 'Pameran' => '◐', 'Talkshow' => '◉'][$this->category] ?? '◆';
    }
}
