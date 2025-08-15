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

    // Lấy banner
    $bannerFiles = glob(public_path('storage/banners/*'));
    $banners = [];
    foreach ($bannerFiles as $file) {
        $banners[] = asset('storage/banners/' . basename($file));
    }

    // ✅ Khởi tạo biến rents để tránh lỗi Undefined variable
    $rents = []; // hoặc có thể là Post::where('type', 'rent')->get();

    return view('index', compact('sales', 'favoriteIds', 'banners', 'rents'));
}

}
