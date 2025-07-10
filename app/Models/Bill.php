<?php

// app/Models/Bill.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'due_date',
        'electricity_price',
        'water_price',
        'fine_amount',
        'other_price',
        'payer_id',
        'payment_date',
        'room_id',
        'room_rent',
        'water_usage',
        'electricity_usage',
        'status',
    ];

    public function payer()
    {
        return $this->belongsTo(User::class, 'payer_id');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
