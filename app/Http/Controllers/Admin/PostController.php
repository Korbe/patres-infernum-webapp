<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Services\ImageStore;
use App\Services\UniqueSlug;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function __construct(private readonly ImageStore $images) {}

    public function index(): Response
    {
        return Inertia::render('admin/posts/Index', [
            'posts' => Post::query()->orderByRaw('published_at is null desc')
                ->orderByDesc('published_at')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/posts/Form', ['post' => null]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Post::query()->create([
            ...$request->safe()->only(['title', 'body', 'published_at']),
            'slug' => UniqueSlug::for(Post::class, $request->string('title')->value()),
            'image_path' => $this->uploadedPath($request),
        ]);

        return $this->done('admin.posts.index', 'News angelegt.');
    }

    public function edit(Post $post): Response
    {
        return Inertia::render('admin/posts/Form', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $old = $post->image_path;
        $new = $this->uploadedPath($request) ?? ($request->boolean('remove_image') ? null : $old);

        // Der Slug bleibt gleich, damit geteilte Links weiter funktionieren.
        $post->update([...$request->safe()->only(['title', 'body', 'published_at']), 'image_path' => $new]);

        if ($old !== $new) {
            $this->images->delete($old);
        }

        return $this->done('admin.posts.index', 'News gespeichert.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        $this->images->delete($post->image_path);

        return $this->done('admin.posts.index', 'News gelöscht.');
    }

    private function uploadedPath(PostRequest $request): ?string
    {
        $file = $request->file('image');

        return $file ? $this->images->store($file, 'news')['path'] : null;
    }
}
