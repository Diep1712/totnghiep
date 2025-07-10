<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class District extends Model
{
    use HasFactory;

    protected $primaryKey  = 'district_id';
    public    $incrementing = true;

    protected $fillable = [
        'district_id',   // tuỳ chọn nếu seed thủ công
        'province_id',
        'name',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'province_id');
    }

    public function wards()
    {
        return $this->hasMany(Ward::class, 'district_id', 'district_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'district_id', 'district_id');
    }
}