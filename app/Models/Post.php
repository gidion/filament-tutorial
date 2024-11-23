<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'thumbnail',
        'color',
        'content',
        'tags',
        'published',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'tags' => 'array',
    ];
    

    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }

    public function authors(){
        return $this->belongsToMany(User::class,'post_user')->withPivot(['order'])->withTimestamps();
    }

    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }
}
