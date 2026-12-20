<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mit Vorzeichen: Neue Bilder kommen nach vorne und bekommen die nächstkleinere Zahl.
        Schema::table('gallery_images', function (Blueprint $table) {
            $table->integer('sort_order')->default(0)->after('caption');
        });
    }

    public function down(): void
    {
        Schema::table('gallery_images', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
