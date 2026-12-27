<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $name
 * @property string $role
 * @property string|null $image_path
 * @property string|null $thumb_path
 * @property int $sort_order
 * @property-read string|null $image_url
 * @property-read string|null $thumb_url
 */
#[Fillable(['name', 'role', 'image_path', 'thumb_path', 'sort_order'])]
#[Appends(['image_url', 'thumb_url'])]
class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    /**
     * Ältere Bilder haben noch kein Vorschaubild, dann wird das große gezeigt.
     */
    public function getThumbUrlAttribute(): ?string
    {
        return $this->thumb_path ? Storage::disk('public')->url($this->thumb_path) : $this->image_url;
    }
}
