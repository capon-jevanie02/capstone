<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recommendation extends Model
{
    protected $fillable = [
        'image_id',
        'title',
        'description',
    ];

    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
