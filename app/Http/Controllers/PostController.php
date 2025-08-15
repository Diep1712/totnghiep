<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\BoardingHouse;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class PostController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        // Lấy tất cả bài viết status = 1, kèm theo hình ảnh
        $posts = Post::with('images')->where('status', 1)->latest()->get();
    
        $sales = $posts->where('type', 1)->take(8);
        $rents = $posts->where('type', 2)->take(8);
        
    
        // Lấy tất cả image_url từ bảng images liên kết với posts (morph)
        $imageUrls = Image::where('imageable_type', Post::class)
            ->whereIn('imageable_id', $posts->pluck('id'))
            ->pluck('image_url');
    
        // banners từ thư mục (giữ nguyên như cũ)
        $banners = collect(File::files(public_path('storage/banners')))
            ->map(fn($file) => $file->getFilename());
    
        return view('index', compact('sales', 'rents', 'banners', 'imageUrls'));
    }
    public function create()
    {
        $boardingHouses = BoardingHouse::where('user_id', Auth::id())->get();
        // $post = new Post(); // Dòng này không cần thiết trong form tạo mới
        return view('posts.create', compact('boardingHouses'));
    }

    /**
     * Lưu bài đăng mới vào cơ sở dữ liệu.
     */
    public function store(Request $request)
    {
        // ----- SỬA VALIDATION -----
        $validatedData = $request->validate([
            'title'             => 'required|string|max:255',
            'description'       => 'required|string', // Đổi 'content' thành 'description'
            'boarding_house_id' => 'required|exists:boarding_houses,id',
            'prices'            => 'nullable|numeric|min:0', // Đổi 'price' thành 'prices'
            'area'              => 'nullable|numeric|min:0',
            'type'              => 'required|in:1,2',
            'images'            => 'nullable|array|max:5',
            'images.*'          => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        // ----- KẾT THÚC SỬA VALIDATION -----

        // Kiểm tra quyền sở hữu nhà trọ (giữ nguyên)
        $boardingHouse = BoardingHouse::where('id', $validatedData['boarding_house_id'])
                                      ->where('user_id', Auth::id())
                                      ->first();

        if (!$boardingHouse) {
            return back()->with('error', 'Nhà trọ bạn chọn không hợp lệ.')->withInput();
        }

        // Bỏ đi phần xử lý cho 'status' vì không còn dùng đến

        DB::beginTransaction();
        try {
            $validatedData['user_id'] = Auth::id();
            // Post::create sẽ dùng các key trong $validatedData để tạo mới
            // Các key này giờ đã khớp với tên cột trong DB
            $post = Post::create($validatedData);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $path = $imageFile->store('posts/' . $post->id, 'public');
                    // Giả sử bảng images có cột image_url để lưu đường dẫn
                    $post->images()->create(['image_url' => $path]);
                }
            }

            DB::commit();
            return redirect()->route('posts.index')->with('success', 'Tạo bài đăng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo bài đăng: ' . $e->getMessage());
            return back()->with('error', 'Đã có lỗi xảy ra trong quá trình xử lý. Vui lòng thử lại.')->withInput();
        }
    }
    public function edit(Post $post)
    {
        // Sử dụng Policy để kiểm tra quyền, đảm bảo người dùng chỉ sửa được bài của mình
        // Bỏ comment dòng dưới nếu bạn đã tạo PostPolicy
        // $this->authorize('update', $post);

        // Lấy danh sách nhà trọ của người dùng để họ có thể chọn lại
        $boardingHouses = BoardingHouse::where('user_id', Auth::id())->get();
        
        // Tải sẵn các hình ảnh liên quan để hiển thị trong form
        $post->load('images');

        return view('posts.edit', compact('post', 'boardingHouses'));
    }

    /**
     * Cập nhật thông tin bài đăng trong cơ sở dữ liệu.
     */
    public function update(Request $request, Post $post)
    {
        // $this->authorize('update', $post);

        // ----- SỬA VALIDATION CHO PHÙ HỢP -----
        $validatedData = $request->validate([
            'title'             => 'required|string|max:255',
            'description'       => 'required|string', // Đổi 'content' thành 'description'
            'boarding_house_id' => 'required|exists:boarding_houses,id',
            'prices'            => 'nullable|numeric|min:0', // Đổi 'price' thành 'prices'
            'area'              => 'nullable|numeric|min:0',
            'type'              => 'required|in:1,2',
            'images'            => 'nullable|array|max:5',
            'images.*'          => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'deleted_images'    => 'nullable|array', // Mảng chứa ID các ảnh cần xóa
            'deleted_images.*'  => 'integer|exists:images,id' // Validate trên bảng images
        ]);
        
        DB::beginTransaction();
        try {
            // Cập nhật thông tin chính của bài đăng
            $post->update($validatedData);

            // Xử lý xóa ảnh cũ nếu có
            if ($request->filled('deleted_images')) {
                foreach ($request->input('deleted_images') as $imageId) {
                    $image = Image::find($imageId);
                    // Kiểm tra xem ảnh này có thực sự thuộc về bài post đang sửa không
                    if ($image && $image->imageable_id === $post->id && $image->imageable_type === Post::class) {
                        Storage::disk('public')->delete($image->image_url); // Dùng đúng tên cột image_url
                        $image->delete();
                    }
                }
            }

            // Xử lý upload hình ảnh mới nếu có
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $imageFile) {
                    $path = $imageFile->store('posts/' . $post->id, 'public');
                    $post->images()->create(['image_url' => $path]); // Dùng đúng tên cột image_url
                }
            }
            
            DB::commit();
            return redirect()->route('posts.index')->with('success', 'Cập nhật bài đăng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Lỗi khi cập nhật bài đăng: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Đã có lỗi xảy ra, vui lòng thử lại.');
        }
    }
    
 
    public function show($id)
    {
        // Lấy bài đăng chi tiết kèm ảnh và thông tin người dùng
        $post = Post::with(['images', 'user'])->findOrFail($id);

        // Nếu chưa có giá theo m2 thì tính
        if (!$post->price_per_m2 && $post->price && $post->area) {
            $post->price_per_m2 = number_format($post->price / $post->area, 2) . ' VNĐ/m²';
        }

        // Các bài viết khác: 8 bài BÁN, 8 bài CHO THUÊ, loại trừ bài hiện tại
        $sales = Post::where('id', '!=', $id)
                    ->where('type', 1)
                    ->where('status', 1)
                    ->latest()
                    ->take(8)
                    ->get();

        $rents = Post::where('id', '!=', $id)
                    ->where('type', 2)
                    ->where('status', 1)
                    ->latest()
                    ->take(8)
                    ->get();

        return view('posts.detail', [
            'post' => $post,
            'sales' => $sales,
            'rents' => $rents,
        ]);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Xóa bài viết thành công.');
    }

    public function index3()
    {
        // 1. Lấy ID của người dùng đang đăng nhập
        $userId = Auth::id();
    
        // 2. Truy vấn các bài viết KÈM THEO HÌNH ẢNH (sửa ở đây)
        $posts = Post::with(['images', 'boardingHouse.address'])
        ->where('user_id', $userId)
        ->latest()
        ->paginate(10);
    
        // 3. Trả về view
        return view('posts.index', compact('posts'));
    }

}
