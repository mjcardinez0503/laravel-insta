<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
class Post extends Model
{

    use SoftDeletes;
    # POST - USER
    # a post belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    # POST - CATEGORY
    # a post has many categories
    public function posts()
    {
        return $this->hasMany(Category::class);
    }

    # POST - CATEGORYPOST
    # a post has many categories
    # retrieve all the categories of a post
    public function categoryPost()
    {
        return $this->hasMany(CategoryPost::class);
    }

    # POST - COMMENT
    # a post has many comments
    # get all the comments of a post
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    # POST - LIKE
    # a post has many likes
    # get all the likes of a post
    # this will be used to count the number of likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    # return TRUE if the post has been liked by the user
    public function isLiked()
    {
        return $this->likes()->where('user_id', Auth::user()->id)->exists();
        // $this->likes() - get all the likes of the post
        // ->where('user_id', Auth::user()->id) - check if the user_id of the like is the same as the logged in user
        // ->exists() - check if there is any like with the user_id of the logged
    }
}
