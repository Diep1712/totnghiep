<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'username', 'password', 'first_name', 'last_name',
    'email', 'phone', 'gender', 'birthday', 'status', 'cccd'
];


    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['birthday' => 'date'];

    public function posts() { return $this->hasMany(Post::class); }
    public function bills() { return $this->hasMany(Bill::class, 'payer_id'); }
    public function rooms() { return $this->belongsToMany(Room::class, 'room_users')->withPivot('status')->withTimestamps(); }
    public function favoritePosts() { return $this->belongsToMany(Post::class, 'favorite_posts')->withPivot('status')->withTimestamps(); }
    public function images() { return $this->morphMany(Image::class, 'imageable'); }
        public function favorites()
    {
        return $this->belongsToMany(Post::class, 'favorite_posts')
                    ->withTimestamps();
    }
   public function boardingHouses()   // camelCase
{
    return $this->hasMany(BoardingHouse::class);
}
public function contract()
{
    return $this->hasOne(Contract::class, 'user_id');
}

}