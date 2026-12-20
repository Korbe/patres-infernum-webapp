<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('news/Index', [
            'posts' => Post::query()->published()->paginate(9),
        ]);
    }

    public function show(Post $post): Response
    {
        // Entwürfe sehen nur angemeldete Admins als Vorschau.
        abort_unless($post->isPublished() || auth()->check(), 404);

        return Inertia::render('news/Show', [
            'post' => $post,
            'more' => Post::query()->published()->whereKeyNot($post->id)->limit(3)->get(),
        ]);
    }
}
