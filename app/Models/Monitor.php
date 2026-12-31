<?php

namespace App\Models;

use Database\Factories\MonitorFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monitor extends Model
{
    /** @use HasFactory<MonitorFactory> */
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

    public function uptimePercentage($days = 30)
    {
        $from = now()->subDays($days);

        $total = $this->checkLogs()->where('checked_at', '>=', $from)->count();

        if ($total == 0) {
            return null;
        }

        $up = $this->checkLogs()
            ->where('checked_at', '>=', $from)
            ->where('is_up', true)
            ->count();

        return round($up / $total * 100, 2);
    }

    public function averageResponseTime($days = 30)
    {
        $average = $this->checkLogs()
            ->where('checked_at', '>=', now()->subDays($days))
            ->avg('response_time_ms');

        if ($average === null) {
            return null;
        }

        return round($average);
    }

    public function dailyUptime($days = 30)
    {
        return $this->checkLogs()
            ->where('checked_at', '>=', now()->subDays($days - 1)->startOfDay())
            ->selectRaw('DATE(checked_at) AS date, ROUND(SUM(is_up) / COUNT(*) * 100, 2) AS uptime')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
