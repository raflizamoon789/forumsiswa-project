<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    public $timestamps = false; // hanya created_at, sesuai ERD

    protected $fillable = [
        'post_id',
        'user_id',
        'created_at',
    ];

    protected $attributes = [
        'created_at' => null,
    ];

    protected static function booted()
    {
        static::creating(function ($like) {
            $like->created_at = now();
        });
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
