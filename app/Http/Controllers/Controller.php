<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function index(Request $request)
    {
        $query = Post::query();

        if ($request->has('category'))
            $query->where('category', $request->category);

            $query->orderBy('created_at', 'desc');

            $posts = $query->paginate(20);
            
            return view('posts.index', ['posts' => $posts]);
    }
}