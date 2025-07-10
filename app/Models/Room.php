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
        return $this->belongsTo(BoardingHouse::class);
    }
    public function users()
{
    return $this->belongsToMany(User::class, 'room_users')
                ->withPivot('status')
                ->withTimestamps();
}


}
