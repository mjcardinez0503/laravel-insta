<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
   

    private $post;
    private $user;

    public function __construct(Post $post, User $user)
    {
        $this->post = $post;
        $this->user = $user;
    }


    public function index()
    {
        $home_posts = $this->getHomePosts();
        $suggested_users = $this->getSuggestedUsers();
        return view('users.home')
                ->with('home_posts', $home_posts)
                ->with('suggested_users', $suggested_users);
    }

    private function getHomePosts()
    {
        $all_posts = $this->post->latest()->get();

        $home_posts =[]; // Initialize an empty array

        foreach ($all_posts as $post) {
            if($post->user->isFollowed() || $post->user->id == Auth::user()->id) {
                $home_posts[] = $post; // Add the post to the array if the user is followed or is the authenticated user
            }
        }

        return $home_posts; // Return the array of posts
    }

    # get the users that the authenticated user is not following
    public function getSuggestedUsers()
    {
        $all_users = $this->user->all()->except(Auth::user()->id); // Get all users except the authenticated user
        $suggested_users = []; // initialize an empty array for suggested users

        foreach($all_users as $user) {
            if(!$user->isFollowed()) { // Check if the user is not followed by the authenticated user
                $suggested_users[] = $user; // Add to suggested users
            }
        }

        return $suggested_users; // Return the array of suggested users
    }

    public function search(Request $request)
    {
        $users = $this->user->where('name', 'like', '%' . $request->search .'%')->get();

        return view('users.search')->with('users', $users)->with('search', $request->search);
    }
}
