<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;

Route::get('/', function () {
    return view('welcome');
});
Post::create([
    'title' => 'はじめての投稿',
    'content' => 'これはテスト投稿です。',
    'published_at' => now(),
]);
Post::create([
    'title' => '2つ目の投稿',
    'content' => 'Eloquentで作成しました。',
    'published_at' => now(),
]);