<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Các thuộc tính có thể được gán hàng loạt.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'password',
        'first_name',
        'last_name',
        'email',
        'phone',
        'cccd',
        'gender',
        'birthday',
        'status',
        'role', // Thêm 'role' vào đây nếu chưa có
    ];

    /**
     * Các thuộc tính nên được ẩn khi serialize.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Các thuộc tính nên được ép kiểu.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'birthday' => 'date',
        'password' => 'hashed', // Đảm bảo mật khẩu luôn được hash tự động
    ];

    /*
    |--------------------------------------------------------------------------
    | MỐI QUAN HỆ (RELATIONSHIPS)
    |--------------------------------------------------------------------------
    */

    /**
     * Lấy danh sách các nhà trọ mà người dùng này sở hữu (vai trò chủ trọ).
     */
    public function boardingHouses()
    {
        return $this->hasMany(BoardingHouse::class, 'user_id');
    }

    /**
     * Lấy danh sách các phòng mà người dùng này đang thuê (vai trò người thuê).
     */
    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'room_users', 'user_id', 'room_id');
    }

    /**
     * Lấy hợp đồng của người dùng (vai trò người thuê).
     */
    public function contract()
    {
        return $this->hasOne(Contract::class, 'user_id');
    }

    /**
     * Lấy các hóa đơn mà người dùng này phải thanh toán.
     */
    public function bills()
    {
        return $this->hasMany(Bill::class, 'payer_id');
    }

    /**
     * Lấy các bài đăng mà người dùng này đã tạo.
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    /**
     * Lấy danh sách các bài đăng yêu thích của người dùng.
     */
    public function favoritePosts()
    {
        return $this->belongsToMany(Post::class, 'favorite_posts', 'user_id', 'post_id')
                    ->withPivot('status')
                    ->withTimestamps();
    }

    /**
     * Lấy các hình ảnh của người dùng (ví dụ: ảnh đại diện).
     */
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    /**
     * Lấy các tin nhắn người dùng đã gửi.
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Lấy các tin nhắn người dùng đã nhận.
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}
