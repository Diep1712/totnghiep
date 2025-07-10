<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\FavoritePost;

class HomeController extends Controller
{
 public function index()
{
    $sales = Post::with('boardingHouse')->latest()->get();
    $favoriteIds = [];

    if (auth()->check()) {
        $favoriteIds = FavoritePost::where('user_id', auth()->id())
            ->pluck('post_id')
            ->toArray();
    }

    return view('index', compact('sales', 'favoriteIds'));
}

}
