<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'posts' => Post::query()->published()->latest('published_at')->paginate(9),
        ]);
    }

    public function show(string $locale, string $slug): View
    {
        $post = Post::query()->published()->where('slug', $slug)->firstOrFail();

        return view('blog.show', [
            'post' => $post,
            'others' => Post::query()->published()->whereKeyNot($post->id)->latest('published_at')->limit(3)->get(),
        ]);
    }
}
