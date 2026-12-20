<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $image_path
 * @property string $thumb_path
 * @property int $width
 * @property int $height
 * @property string|null $caption
 * @property int $sort_order
 * @property-read string $image_url
 * @property-read string $thumb_url
 */
#[Fillable(['image_path', 'thumb_path', 'width', 'height', 'caption', 'sort_order'])]
#[Appends(['image_url', 'thumb_url'])]
class GalleryImage extends Model
{
    public function getImageUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->image_path);
    }

    public function getThumbUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->thumb_path);
    }
}
