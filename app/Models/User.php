<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Level 1 = 0–49, Level 2 = 50–149, Level 3 = 150–299, dst.
    public const LEVEL_THRESHOLDS = [0, 50, 150, 300, 500, 800];

    protected $fillable = [
        'name',
        'nis',
        'email',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isStaff(): bool
    {
        return $this->hasRole('moderator', 'admin');
    }

    protected function level(): Attribute
    {
        return Attribute::get(function () {
            $level = 1;
            foreach (self::LEVEL_THRESHOLDS as $i => $min) {
                if ($this->points >= $min) {
                    $level = $i + 1;
                }
            }
            return $level;
        });
    }

    public function nextLevelPoints(): ?int
    {
        // $this->level berbasis 1, sehingga indeks ambang level berikutnya = level
        return self::LEVEL_THRESHOLDS[$this->level] ?? null;
    }

    public function levelProgressPercent(): int
    {
        $current = self::LEVEL_THRESHOLDS[$this->level - 1];
        $next = $this->nextLevelPoints();
        if ($next === null) {
            return 100;
        }
        $earned = max($this->points, $current) - $current;
        return (int) max(0, min(100, round($earned / ($next - $current) * 100)));
    }

    // Satu titik untuk tujuan setelah login.
    public function homeRoute(): string
    {
        return match ($this->role) {
            'admin'     => 'admin.dashboard',
            'moderator' => 'moderator.dashboard',
            default     => 'posts.index',
        };
    }

    public function pointLogs(): HasMany
    {
        return $this->hasMany(PointLog::class);
    }

    // Komunitas yang diikuti siswa ini
    public function communities(): BelongsToMany
    {
        return $this->belongsToMany(Community::class, 'community_user')
            ->withPivot('created_at');
    }

    // Post yang dibuat user ini
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // Komentar yang ditulis user ini
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Like yang diberikan user ini
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function commentLikes(): HasMany
    {
        return $this->hasMany(CommentLike::class);
    }

    // Laporan yang dibuat user ini (sebagai pelapor)
    public function reportsMade(): HasMany
    {
        return $this->hasMany(Report::class, 'reported_by');
    }

    // Laporan yang ditindaklanjuti user ini (sebagai moderator/admin)
    public function reportsHandled(): HasMany
    {
        return $this->hasMany(Report::class, 'handled_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isModerator(): bool
    {
        return $this->role === 'moderator';
    }
}
