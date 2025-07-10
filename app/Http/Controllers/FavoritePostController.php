<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\FavoritePost;
use Illuminate\Support\Facades\Auth;

class FavoritePostController extends Controller
{
    public function toggle(Post $post)
    {
        $userId = Auth::id();

        $favorite = FavoritePost::where('user_id', $userId)
            ->where('post_id', $post->id)
            ->first();

        if ($favorite) {
            $favorite->delete(); // Gỡ yêu thích
        } else {
            FavoritePost::create([
                'user_id' => $userId,
                'post_id' => $post->id,
            ]);
        }

        return redirect()->back();
    }
}
