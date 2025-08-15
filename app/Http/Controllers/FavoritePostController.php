<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\FavoritePost;
use Illuminate\Support\Facades\Auth;

class FavoritePostController extends Controller
{
    public function index()
    {
        $favorites = FavoritePost::with([
            'post.images',
            'post.user',
            'post.boardingHouse.address',
        ])
        ->where('user_id', Auth::id())
        ->get();

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Thêm hoặc gỡ yêu thích
     */
    public function toggle(Post $post)
    {
        $userId = Auth::id();

        $favorite = FavoritePost::where('user_id', $userId)
            ->where('post_id', $post->id)
            ->first();

        if ($favorite) {
            $favorite->delete(); // Gỡ khỏi yêu thích
        } else {
            FavoritePost::create([
                'user_id' => $userId,
                'post_id' => $post->id,
            ]);
        }

        return redirect()->back();
    }

    /**
     * Xoá bài viết khỏi danh sách yêu thích
     */
    public function remove(Post $post)
    {
        FavoritePost::where('user_id', Auth::id())
            ->where('post_id', $post->id)
            ->delete();

        return redirect()->back()->with('success', 'Đã xoá khỏi danh sách yêu thích.');
    }
}
