<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest()->get();

        return view('welcome', compact('posts'));
    }

    public function buttons(): View
    {
        return view('buttons');
    }
}
