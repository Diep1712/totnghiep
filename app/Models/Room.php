<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $table = 'rooms';

    /**
     * Các trường được phép gán dữ liệu hàng loạt
     */
    protected $fillable = [
        'area',
        'price',
        'name',
        'creator_id',
        'capacity',
        'description',
        'boarding_house_id',
        'status',
    ];

    /**
     * Ép kiểu dữ liệu nếu cần
     */
    protected $casts = [
        'area' => 'float',
        'price' => 'integer',
        'capacity' => 'integer',
        'status' => 'integer',
    ];

   
    public function boardingHouse()
    {
        return $this->belongsTo(BoardingHouse::class, 'boarding_house_id');
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'room_users', 'room_id', 'user_id');
    }

    /**
     * Lấy danh sách hóa đơn của phòng.
     */
    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
    public function creator()
    {
        // Một phòng 'thuộc về' một User (người tạo) qua cột 'creator_id'
        return $this->belongsTo(User::class, 'creator_id');
    }
}
