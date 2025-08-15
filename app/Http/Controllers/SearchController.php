<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        // Lấy từ khóa tìm kiếm từ request
        $query = $request->input('q');

        // Khởi tạo một collection rỗng
        $results = collect();

        // Chỉ thực hiện tìm kiếm nếu có từ khóa
        if ($query) {
            $results = Post::with(['images', 'boardingHouse.address']) // Tải sẵn các quan hệ để tối ưu
                ->where('title', 'like', '%' . $query . '%') // 1. Tìm trong cột `title` của bảng `posts`
                
                // 2. Hoặc tìm trong bảng `addresses` thông qua các quan hệ
                ->orWhereHas('boardingHouse.address', function ($subQuery) use ($query) {
                    $subQuery->where('full_address', 'like', '%' . $query . '%');
                })
                
                ->latest() // Sắp xếp kết quả mới nhất lên đầu
                ->paginate(12); // Phân trang kết quả
        }

        // Trả về view với kết quả và từ khóa
        return view('search-results', [
            'results' => $results,
            'query'   => $query
        ]);
    }
}