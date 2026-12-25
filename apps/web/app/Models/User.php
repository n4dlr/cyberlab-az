<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';
    public const ROLE_INSTRUCTOR = 'instructor';
    public const ROLE_ADMIN = 'admin';

    public const ROLES = [
        self::ROLE_STUDENT,
        self::ROLE_INSTRUCTOR,
        self::ROLE_ADMIN,
    ];

    protected $fillable = [
        'name',
        'email',
        'password_hash',
        'role',
        'totp_secret',
        'totp_last_used_slice',
        'totp_recovery_codes',
        'locale',
        'theme',
        'ethics_accepted_at',
        'last_seen_at',
        'disabled_at',
        'email_verified_at',
    ];

    protected $hidden = [
        'password_hash',
        'totp_secret',
        'totp_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'totp_secret' => 'encrypted',
            'totp_last_used_slice' => 'integer',
            'totp_recovery_codes' => 'array',
            'ethics_accepted_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'disabled_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isInstructor(): bool
    {
        return $this->role === self::ROLE_INSTRUCTOR;
    }

    public function isDisabled(): bool
    {
        return $this->disabled_at !== null;
    }

    public function hasTwoFactorEnabled(): bool
    {
        return ! empty($this->totp_secret);
    }

    public function hasAcceptedEthics(): bool
    {
        return $this->ethics_accepted_at !== null;
    }

    public function userSessions(): HasMany
    {
        return $this->hasMany(UserSession::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function reviewCards(): HasMany
    {
        return $this->hasMany(ReviewCard::class);
    }

    public function labInstances(): HasMany
    {
        return $this->hasMany(LabInstance::class);
    }

    public function flags(): HasMany
    {
        return $this->hasMany(Flag::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function hintUnlocks(): HasMany
    {
        return $this->hasMany(HintUnlock::class);
    }

    public function writeups(): HasMany
    {
        return $this->hasMany(Writeup::class, 'author_id');
    }

    public function xpEvents(): HasMany
    {
        return $this->hasMany(XpEvent::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')->withPivot('awarded_at')->withTimestamps();
    }

    public function ownedTeams(): HasMany
    {
        return $this->hasMany(Team::class, 'owner_id');
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_members')->withPivot('role')->withTimestamps();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_id');
    }
}
