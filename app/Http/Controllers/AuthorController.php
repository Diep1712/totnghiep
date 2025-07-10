<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;

class AuthorController extends Controller
{
    public function show($id)
    {
        $author = User::findOrFail($id);
        $posts = Post::where('user_id', $id)->latest()->get();

        return view('author.posts', compact('author', 'posts'));
    }
}
