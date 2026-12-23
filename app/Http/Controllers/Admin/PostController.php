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
    private const NO_IMAGE = ['image_path' => null, 'thumb_path' => null, 'image_width' => null, 'image_height' => null];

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
            ...$this->uploadedImage($request) ?? [],
        ]);

        return $this->done('admin.posts.index', 'News angelegt.');
    }

    public function edit(Post $post): Response
    {
        return Inertia::render('admin/posts/Form', ['post' => $post]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $old = [$post->image_path, $post->thumb_path];
        $image = $this->uploadedImage($request) ?? ($request->boolean('remove_image') ? self::NO_IMAGE : []);

        // Der Slug bleibt gleich, damit geteilte Links weiter funktionieren.
        $post->update([...$request->safe()->only(['title', 'body', 'published_at']), ...$image]);

        if ($image !== []) {
            $this->images->delete(...$old);
        }

        return $this->done('admin.posts.index', 'News gespeichert.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();
        $this->images->delete($post->image_path, $post->thumb_path);

        return $this->done('admin.posts.index', 'News gelöscht.');
    }

    /**
     * @return array{image_path: string, thumb_path: string, image_width: int, image_height: int}|null
     */
    private function uploadedImage(PostRequest $request): ?array
    {
        $file = $request->file('image');

        if (! $file) {
            return null;
        }

        $image = $this->images->storeWithThumbnail($file, 'news');

        return [
            'image_path' => $image['path'],
            'thumb_path' => $image['thumb_path'],
            'image_width' => $image['width'],
            'image_height' => $image['height'],
        ];
    }
}
