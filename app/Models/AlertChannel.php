<?php

namespace App\Models;

use Database\Factories\AlertChannelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlertChannel extends Model
{
    /** @use HasFactory<AlertChannelFactory> */
    use HasFactory;

    protected $fillable = [
        'workspace_id',
        'type',
        'target',
        'cooldown_min',
        'is_active',
    ];

    protected $casts = [
        'target' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }
}
