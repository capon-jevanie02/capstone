<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'file_path',
        'face_meta',
        'ephemeral',
    ];

    // If face_meta is stored as JSON
    protected $casts = [
        'face_meta' => 'array',
        'ephemeral' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }
}
