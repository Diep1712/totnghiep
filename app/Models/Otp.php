<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    use HasFactory;

    protected $table = 'otps';

    /**
     * Các cột có thể gán dữ liệu hàng loạt.
     */
    protected $fillable = [
        'email',
        'otp',
        'expire_time',
        'phone_number',
    ];

    /**
     * Ép kiểu cho các trường.
     */
    protected $casts = [
        'expire_time' => 'datetime',
    ];
}
