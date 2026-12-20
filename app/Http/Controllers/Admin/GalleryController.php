<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Services\ImageStore;
use App\Services\SortOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageStore $images) {}

    public function index(): Response
    {
        return Inertia::render('admin/gallery/Index', [
            'images' => GalleryImage::query()->orderBy('sort_order')->latest('id')->get(),
        ]);
    }

    /**
     * Die Oberfläche schickt jedes Bild einzeln, damit viele Fotos nicht am Upload-Limit des Hosters scheitern.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'],
        ], attributes: ['image' => 'Bild']);

        $stored = $this->images->storeWithThumbnail($request->file('image'), 'gallery');

        GalleryImage::query()->create([
            'image_path' => $stored['path'],
            'thumb_path' => $stored['thumb_path'],
            'width' => $stored['width'],
            'height' => $stored['height'],
            'sort_order' => (int) GalleryImage::query()->min('sort_order') - 1,
        ]);

        return to_route('admin.gallery.index');
    }

    public function reorder(Request $request): RedirectResponse
    {
        SortOrder::save($request, GalleryImage::class, newFirst: true);

        return $this->done('admin.gallery.index', 'Reihenfolge gespeichert.');
    }

    public function update(Request $request, GalleryImage $image): RedirectResponse
    {
        $image->update($request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
        ], attributes: ['caption' => 'Bildtext']));

        return $this->done('admin.gallery.index', 'Bildtext gespeichert.');
    }

    public function destroy(GalleryImage $image): RedirectResponse
    {
        $image->delete();
        $this->images->delete($image->image_path, $image->thumb_path);

        return $this->done('admin.gallery.index', 'Bild gelöscht.');
    }
}
