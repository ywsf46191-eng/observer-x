<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monitor extends Model
{
    /** @use HasFactory<\Database\Factories\MonitorFactory> */
    use HasFactory;
        protected $fillable = [
        'workspace_id',
        'name',
        'url',
        'interval_sec',
        'keyword',
        'status',
        'is_active',
        'ssl_expires_at',
        'last_checked_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ssl_expires_at' => 'datetime',
        'last_checked_at' => 'datetime',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function checkLogs()
    {
        return $this->hasMany(CheckLog::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}