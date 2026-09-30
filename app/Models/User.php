<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nis',
        'email',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Komunitas yang diikuti siswa ini
    public function communities()
    {
        return $this->belongsToMany(Community::class, 'community_user')
            ->withPivot('created_at');
    }

    // Post yang dibuat user ini
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Komentar yang ditulis user ini
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Like yang diberikan user ini
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Laporan yang dibuat user ini (sebagai pelapor)
    public function reportsMade()
    {
        return $this->hasMany(Report::class, 'reported_by');
    }

    // Laporan yang ditindaklanjuti user ini (sebagai moderator/admin)
    public function reportsHandled()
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
