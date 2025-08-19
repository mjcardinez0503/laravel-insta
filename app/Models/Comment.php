<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    # COMMENT - USER
    # a comment belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed(); 
    }
}
