<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FavoritePost;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Post $post)
    {
        $userId = Auth::id();

        $favorite = FavoritePost::where('user_id', $userId)
            ->where('post_id', $post->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
        } else {
            FavoritePost::create([
                'user_id' => $userId,
                'post_id' => $post->id,
                'status' => 1
            ]);
        }

        return redirect()->back();
    }

    public function index()
    {
        $favorites = FavoritePost::with('post')->where('user_id', Auth::id())->get();
        return view('favorites.index', compact('favorites'));
    }

    public function destroy(Post $post)
    {
        FavoritePost::where('user_id', Auth::id())->where('post_id', $post->id)->delete();
        return redirect()->route('favorites.index');
    }
}
