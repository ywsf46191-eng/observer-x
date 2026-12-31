<?php

namespace App\Models;

use Database\Factories\WorkspaceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    /** @use HasFactory<WorkspaceFactory> */
    use HasFactory;

    protected $fillable = ['owner_id', 'name', 'slug', 'is_public'];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Members attached through user_workspace.
     *
     * The workspace owner is not stored in this pivot. Authorization must also
     * check owner_id (see isOwnedBy() and roleFor()).
     */
    public function members()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function monitors()
    {
        return $this->hasMany(Monitor::class);
    }

    public function alertChannels()
    {
        return $this->hasMany(AlertChannel::class);
    }

    /**
     * The owner is identified by owner_id, not by a user_workspace role.
     */
    public function isOwnedBy(User $user): bool
    {
        return (int) $this->owner_id === (int) $user->id;
    }

    /**
     * Return "owner", the pivot role ("admin" or "member"), or null.
     */
    public function roleFor(User $user): ?string
    {
        if ($this->isOwnedBy($user)) {
            return 'owner';
        }

        $member = $this->members()->whereKey($user->id)->first();

        return $member?->pivot?->role;
    }
}
