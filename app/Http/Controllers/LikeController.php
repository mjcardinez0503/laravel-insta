<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    private $like;

    public function __construct(Like $like)
    {
        $this->like = $like;
    }

    public function store($post_id)
    {
        $this->like->user_id = Auth::user()->id; //who liked the post
        $this->like->post_id = $post_id; //which post was liked
        $this->like->save();

        return redirect()->back();
    }

    public function destroy($post_id)
    {
        $this->like // get the list of likes
            ->where('user_id', Auth::user()->id) //if the user_id is the same as the logged in user
            ->where('post_id', $post_id) //if the post_id is the same as the post being unliked
            ->delete();
        
        return back();
    }
}
