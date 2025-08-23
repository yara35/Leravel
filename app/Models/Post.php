<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['title', 'description', 'user_id', 'image_path','original_image_name','slug'];
    
    function user()
    {
       return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

       protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            return $this->image_path ? asset('storage/' . $this->image_path) : null;
        });
    }
}
