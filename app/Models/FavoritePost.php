<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;  

class FavoritePost extends Model
{
    protected $table = 'favorite_posts';

    protected $fillable = [
        'user_id',
        'post_id',
        'status'
    ];
    
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
