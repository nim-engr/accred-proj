<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Audit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'created_by_leader_id',
    ];

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_leader_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'audit_user_assignments', 'audit_id', 'user_id');
    }

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
