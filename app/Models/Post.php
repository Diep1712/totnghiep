<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $table = 'posts';

    protected $fillable = [
        'boarding_house_id','title','image_url','address',
        'electricity_price','water_price','other_price',
        'name','user_id','max_rent','min_rent',
        'max_area','min_area','type','status',
    ];

    protected $casts = [
        'electricity_price' => 'integer',
        'water_price'       => 'integer',
        'other_price'       => 'integer',
        'max_rent'          => 'integer',
        'min_rent'          => 'integer',
        'max_area'          => 'integer',
        'min_area'          => 'integer',
        'type'              => 'integer',
        'status'            => 'integer',
    ];

    /* ---------- Quan hệ ---------- */
    public function boardingHouse()
    {
        return $this->belongsTo(BoardingHouse::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Đa hình: Post -> images */
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable'); // chuẩn Laravel
    }

    /** Bài viết được người dùng yêu thích */
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorite_posts')
                    ->withTimestamps();
    }
}

