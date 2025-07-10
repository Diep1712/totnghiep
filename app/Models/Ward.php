<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',           // tuỳ chọn (nếu muốn tự gán id khi seed)
        'district_id',
        'name',
    ];

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'wards_id', 'id');
    }
}
