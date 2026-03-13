<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role_id',
        'team',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * User belongs to a Role
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Audits created by this user as leader
     */
    public function auditsLed(): HasMany
    {
        return $this->hasMany(Audit::class, 'created_by_leader_id');
    }

    /**
     * Audits assigned to this user
     */
    public function audits(): BelongsToMany
    {
        return $this->belongsToMany(Audit::class, 'audit_user_assignments', 'user_id', 'audit_id');
    }

    /**
     * Areas assigned to this user
     */
    public function areas(): BelongsToMany
    {
        return $this->belongsToMany(Area::class, 'area_user_assignments', 'user_id', 'area_id');
    }

    /**
     * Areas created by this user
     */
    public function areasCreated(): HasMany
    {
        return $this->hasMany(Area::class, 'created_by');
    }

    /**
     * Folders created by this user
     */
    public function foldersCreated(): HasMany
    {
        return $this->hasMany(Folder::class, 'created_by');
    }

    /**
     * Files uploaded by this user
     */
    public function filesUploaded(): HasMany
    {
        return $this->hasMany(StoredFile::class, 'uploaded_by');
    }

    /**
     * Files approved by this user
     */
    public function filesApproved(): HasMany
    {
        return $this->hasMany(StoredFile::class, 'approved_by');
    }

    /**
     * File versions uploaded by this user
     */
    public function fileVersionsUploaded(): HasMany
    {
        return $this->hasMany(FileVersion::class, 'uploaded_by');
    }

    /**
     * Activity logs for this user
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
