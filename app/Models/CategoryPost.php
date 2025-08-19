<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryPost extends Model
{
    // category_posts - category_post
    protected $table = 'category_post';
    // allow mass assignment
    protected $fillable = ['post_id', 'category_id'];
    public $timestamps = false;

    # to get the name of the category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
