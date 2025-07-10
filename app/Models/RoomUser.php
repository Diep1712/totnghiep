<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomUser extends Model
{
    use HasFactory;

    protected $table = 'room_users'; // Tên bảng trung gian

    protected $fillable = [
        'room_id',
        'user_id',
        'status',
    ];

    /**
     * Quan hệ: Người dùng thuê phòng
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ: Thuê phòng nào
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
