<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Post extends Model
{
    use HasFactory;
}
$posts = Post::all();
$post = Post::find($id);

Post::create([
    'title' => 'タイトル',
    'content' => '本文',
    'published_at' => now(),
]);
$post->update(['title' => '新しいタイトル']);
$post->delete();