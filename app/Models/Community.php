<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',
    ];

    // Siswa yang tergabung di komunitas ini
    public function members()
    {
        return $this->belongsToMany(User::class, 'community_user')
            ->withPivot('created_at');
    }

    // Alias untuk relasi anggota/user
    public function users()
    {
        return $this->members();
    }

    // Post di dalam komunitas ini
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
