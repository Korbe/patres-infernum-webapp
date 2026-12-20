<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            // Tages-Prüfsumme, aus der sich weder IP-Adresse noch Person ableiten lässt
            $table->char('visitor', 32)->index();
            $table->string('path', 191);
            $table->boolean('is_entry');
            $table->string('source', 60)->nullable();
            $table->char('country', 2)->nullable();
            $table->string('language', 6)->nullable();
            $table->string('device', 20);
            $table->string('browser', 40)->nullable();
            $table->string('os', 40)->nullable();
            $table->timestamp('created_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
