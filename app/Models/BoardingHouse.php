<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoardingHouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',               // tuỳ chọn nếu muốn gán tay
        'address_id',
        'user_id',
        'name',
        'description',
        'electricity_price',
        'water_price',
        'other_price',
        'min_area',
        'max_area',
        'min_rent',
        'max_rent',
        'status',
    ];

    protected $casts = [
        'electricity_price' => 'integer',
        'water_price'       => 'integer',
        'other_price'       => 'integer',
        'min_area'          => 'integer',
        'max_area'          => 'integer',
        'min_rent'          => 'integer',
        'max_rent'          => 'integer',
        'status'            => 'boolean',
    ];

    public function address() { return $this->belongsTo(Address::class); }
    public function user()    { return $this->belongsTo(User::class); }
    public function images()  { return $this->morphMany(Image::class, 'imageable'); }
       public function rooms()
    {
        return $this->hasMany(Room::class, 'boarding_house_id');
    }
    public function tenants()
{
    // Đây là một mối quan hệ phức tạp: BoardingHouse -> hasMany -> Room -> belongsToMany -> User
    // Chúng ta sẽ xây dựng một truy vấn để lấy ra tất cả User liên quan.
    return $this->hasManyThrough(
        \App\Models\User::class, 
        \App\Models\Room::class,
        'boarding_house_id', // Khóa ngoại trên bảng rooms
        'id',                // Khóa ngoại trên bảng users (trong bảng room_users)
        'id',                // Khóa chính trên bảng boarding_houses
        'id'                 // Khóa chính trên bảng rooms
    )->join('room_users', 'users.id', '=', 'room_users.user_id')
     ->whereColumn('rooms.id', 'room_users.room_id');
}
}
