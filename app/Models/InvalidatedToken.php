<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvalidatedToken extends Model
{
    use HasFactory;

    protected $table = 'invalidated_tokens';

    protected $primaryKey = 'id';
    public $incrementing = false; // Vì khóa chính là string, không auto-increment
    protected $keyType = 'string'; // Laravel sẽ hiểu ID là string

    protected $fillable = [
        'id',
        'expire_time',
    ];

    protected $casts = [
        'expire_time' => 'datetime',
    ];
}
