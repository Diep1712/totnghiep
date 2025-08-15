<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * Xác định xem người dùng có thể cập nhật bài viết không.
     */
    public function update(User $user, Post $post): bool
    {
        // Chỉ trả về TRUE nếu user_id của bài viết
        // khớp với id của người dùng đang đăng nhập.
        return $user->id === $post->user_id;
    }

    /**
     * Xác định xem người dùng có thể xóa bài viết không.
     */
    public function delete(User $user, Post $post): bool
    {
        // Thường thì logic xóa và cập nhật là giống nhau
        return $user->id === $post->user_id;
    }

    // Bạn cũng có thể thêm các phương thức khác như create, view, etc.
    // Ví dụ, bất kỳ ai đăng nhập cũng có thể tạo bài viết
    public function create(User $user): bool
    {
        return true; 
    }
}