<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipApplication extends Model
{
    public const STATUSES = ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];

    public const BADGES = ['menunggu' => 'wa', 'diproses' => '', 'disetujui' => 'ok', 'ditolak' => 'er'];

    public const EVENT_TYPES = ['Konser', 'Festival', 'Seminar', 'Workshop', 'Pameran', 'Talkshow', 'Teater', 'Lainnya'];

    protected $fillable = ['user_id', 'organizer_name', 'company', 'contact_name', 'email', 'whatsapp', 'event_type',
        'expected_visitors', 'event_date', 'location', 'description', 'document_path', 'document_name', 'status'];

    protected $casts = ['event_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
