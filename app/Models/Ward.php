<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    protected $primaryKey = 'ward_id'; // Thêm dòng này
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'ward_id',
        'district_id',
        'name',
    ];

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'wards_id', 'ward_id'); // Sửa ở đây
    }
}
