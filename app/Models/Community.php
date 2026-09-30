<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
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

    // Post di dalam komunitas ini
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
