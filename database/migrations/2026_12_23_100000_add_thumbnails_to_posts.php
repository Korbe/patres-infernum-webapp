<?php

use App\Services\ImageStore;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('thumb_path')->nullable()->after('image_path');
            $table->unsignedInteger('image_width')->nullable()->after('thumb_path');
            $table->unsignedInteger('image_height')->nullable()->after('image_width');
        });

        // Vorschaubilder für bestehende News. Fehlt eine Datei, bleibt es beim großen Bild.
        foreach (DB::table('posts')->whereNotNull('image_path')->get(['id', 'image_path']) as $post) {
            $thumbnail = app(ImageStore::class)->thumbnailFor($post->image_path);

            if ($thumbnail !== null) {
                DB::table('posts')->where('id', $post->id)->update([
                    'thumb_path' => $thumbnail['thumb_path'],
                    'image_width' => $thumbnail['width'],
                    'image_height' => $thumbnail['height'],
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['thumb_path', 'image_width', 'image_height']);
        });
    }
};
