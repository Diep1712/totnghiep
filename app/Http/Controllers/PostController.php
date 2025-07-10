<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\BoardingHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class PostController extends Controller
{
  public function index()
    {
        $posts = Post::where('status', 1)->latest()->get();

        $sales = $posts->where('type', 1);
        $rents = $posts->where('type', 2);
        
$banners = collect(File::files(public_path('storage/banners')))
              ->map(fn($file) => $file->getFilename());
 
        // TRUYỀN ĐỦ BIẾN $sales VÀ $rents
        return view('index', compact('sales', 'rents','banners'));
    }


        public function create()
    {
        $boardingHouses = BoardingHouse::all(); // lấy danh sách nhà trọ
        return view('posts.create', compact('boardingHouses'));
    }
public function edit(Post $post)
{
    $boardingHouses = \App\Models\BoardingHouse::all(); // Lấy danh sách nhà trọ để đổ vào dropdown

    return view('posts.edit', compact('post', 'boardingHouses'));
}




public function update(Request $request, Post $post)
{
    // ❶ Loại bỏ dấu . hoặc , trong các ô nhập tiền
    foreach (['electricity_price','water_price','other_price','min_rent','max_rent'] as $col) {
        if ($request->filled($col)) {
            $request->merge([
                $col => str_replace(['.',',',' '], '', $request->$col),
            ]);
        }
    }

    // ❷ Validate đầy đủ – giống store() nhưng dùng nullable & sometimes
    $validated = $request->validate([
        'boarding_house_id' => 'sometimes|exists:boarding_houses,id',

        'title'   => 'required|string|max:255',
        'image_url' => 'nullable|url',
        'address' => 'nullable|string|max:255',

        'electricity_price' => 'nullable|numeric|min:0',
        'water_price'       => 'nullable|numeric|min:0',
        'other_price'       => 'nullable|numeric|min:0',

        'name' => 'required|string|max:255',

        'min_rent' => 'required|integer|min:0',
        'max_rent' => 'required|integer|min:0|gte:min_rent',

        'min_area' => 'required|integer|min:0',
        'max_area' => 'required|integer|min:0|gte:min_area',

        'type'   => 'required|integer|in:1,2',
        'status' => 'sometimes|integer|in:0,1',
    ]);

    // ❸ Cập nhật
    $post->update($validated);

    return redirect()->route('posts.index')
                     ->with('success', 'Cập nhật bài viết thành công.');
}



    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Xóa bài viết thành công.');
    }

    public function store(Request $request)
    {
       
    
        Post::create([
            'boarding_house_id' => $request->boarding_house_id,
            'title' => $request->title,
            'image_url' => $request->image_url,
            'address' => $request->address,
            'electricity_price' => $request->electricity_price,
            'water_price' => $request->water_price,
            'other_price' => $request->other_price,
            'name' => $request->name,
            'user_id' => Auth::id(),
            'min_rent' => $request->min_rent,
            'max_rent' => $request->max_rent,
            'min_area' => $request->min_area,
            'max_area' => $request->max_area,
            'type' => $request->type,
            'status' => 1
        ]);

        return redirect()->route('posts.create')->with('success', 'Đã thêm bài viết thành công!');
    }
 
public function show($id)
{
    // Bài đăng chính + ảnh
    $post = Post::with('images', 'user')->findOrFail($id);

    // Toàn bộ bài viết khác (sale + rent), loại trừ bài đang xem
    $sales  = Post::where('id', '!=', $id)
                ->latest()
                ->take(16)
                ->get();
    
                 $rent  = Post::where('id', '!=', $id)
                ->latest()
                ->take(16)
                ->get();

    return view('posts.detail', [
        'post' => $post,
        'sales'  => $sales,
         'rent'  => $rent,  // Blade sẽ tách sale / rent bằng where('type', ...)
    ]);
}



}
