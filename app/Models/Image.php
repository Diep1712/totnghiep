<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'imageable_id',
        'imageable_type',
        'image_url',
        'status',
    ];

    protected $casts = [ 'status' => 'boolean' ];
    public function imageable()
    {
        return $this->morphTo();
    }
}