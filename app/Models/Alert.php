<?php

namespace App\Models;

use Database\Factories\AlertFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    /** @use HasFactory<AlertFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'alert_channel_id',
        'monitor_id',
        'incident_id',
        'type',
        'status',
        'message',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function alertChannel()
    {
        return $this->belongsTo(AlertChannel::class);
    }

    public function monitor()
    {
        return $this->belongsTo(Monitor::class);
    }

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
}
