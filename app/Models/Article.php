<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $guarded = [];


    protected $table = 'articles';

    public function articlesable()
    {
        return $this->morphTo();
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentsable');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imagesable');
    }
}
