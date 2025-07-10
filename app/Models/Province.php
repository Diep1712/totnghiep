<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $primaryKey  = 'province_id';
    public    $incrementing = true;

    // liệt kê **mọi cột** bạn cho phép gán – ở đây bảng chỉ có 2 cột
    protected $fillable = [
        'province_id',   // nếu bạn insert thủ công ID
        'name',
    ];

    public function districts()
    {
        return $this->hasMany(District::class, 'province_id', 'province_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'province_id', 'province_id');
    }
}