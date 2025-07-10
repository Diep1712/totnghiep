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
}