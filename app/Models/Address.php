<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',               // nếu cần mass‑assign id (thường không)
        'house_number',
        'street_name',
        'full_address',
        'province_id',
        'district_id',
        'wards_id',
        'status',
    ];

    protected $casts = [ 'status' => 'boolean' ];

    public function ward()      { return $this->belongsTo(Ward::class, 'wards_id'); }
    public function district()  { return $this->belongsTo(District::class, 'district_id', 'district_id'); }
    public function province()  { return $this->belongsTo(Province::class, 'province_id', 'province_id'); }
}
