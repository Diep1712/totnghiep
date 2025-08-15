<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Post extends Model
{
    use HasFactory;

    /**
     * Tên bảng trong cơ sở dữ liệu.
     *
     * @var string
     */
    protected $table = 'posts';

    /**
     * Các thuộc tính có thể được gán hàng loạt.
     *
     * @var array
     */
    protected $fillable = [
        'boarding_house_id',
        'title',
        'description',
        'user_id',
        'prices',
        'area',
        'type',
        'status',
    ];

    /**
     * Chuyển đổi kiểu dữ liệu cho các thuộc tính.
     *
     * @var array
     */
    protected $casts = [
        'prices' => 'integer',
        'area'   => 'integer',
        'type'   => 'integer',
        'status' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships / Các mối quan hệ
    |--------------------------------------------------------------------------
    */

    /**
     * Lấy nhà trọ mà bài viết này thuộc về.
     */
    public function boardingHouse(): BelongsTo
    {
        return $this->belongsTo(BoardingHouse::class, 'boarding_house_id');
    }

    /**
     * Lấy người dùng đã tạo bài viết này.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Lấy tất cả hình ảnh của bài viết (quan hệ đa hình).
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}