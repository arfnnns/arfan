<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'kelas',
        'nilai',
        'image',
    ];

    // Relasi ke Genre
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
