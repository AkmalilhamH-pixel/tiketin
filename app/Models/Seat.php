<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = ['locked_until' => 'datetime'];

    public function tier() { return $this->belongsTo(Tier::class); }
    public function order() { return $this->belongsTo(Order::class); }

    public function isQuota(): bool { return str_starts_with((string) $this->section, 'GA'); }

    public function getLabelAttribute(): string
    {
        if ($this->isQuota()) return 'Tanpa nomor';

        return ($this->section ? $this->section.'-' : '').$this->row.$this->number;
    }

    // indeks baris global: A = 0 (terdekat panggung) ... L = 11
    public function getGAttribute(): int { return strpos('ABCDEFGHIJKL', $this->row); }
}
