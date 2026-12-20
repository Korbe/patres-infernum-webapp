<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type', 20)->default('lauf');
            $table->date('starts_on')->index();
            $table->date('ends_on')->nullable();
            $table->string('starts_at', 5)->nullable();
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_own')->default(false);
            $table->timestamps();
        });

        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('thumb_path');
            $table->unsignedInteger('width');
            $table->unsignedInteger('height');
            $table->string('caption')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('body')->nullable();
            $table->string('image_path')->nullable();
            $table->dateTime('published_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('hosted_runs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->dateTime('takes_place_at')->index();
            $table->string('location');
            $table->date('registration_deadline');
            $table->boolean('registration_enabled')->default(true);
            $table->text('intro');
            $table->text('info');
            $table->text('terms');
            $table->timestamps();
        });

        Schema::create('run_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hosted_run_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('neu');
            $table->string('club_name');
            $table->string('chair_name');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            $table->string('zvr');
            $table->unsignedSmallInteger('participants_count');
            $table->unsignedSmallInteger('runners_count');
            $table->string('arrival', 20);
            $table->unsignedSmallInteger('founded_year');
            $table->string('mask_carver');
            $table->string('fur_supplier');
            $table->unsignedSmallInteger('members_count');
            $table->text('history');
            $table->string('counter_invitation', 20);
            $table->string('participant_list_path')->nullable();
            $table->string('participant_list_name')->nullable();
            $table->string('signature_path');
            $table->string('signature_name');
            $table->text('terms_snapshot');
            $table->dateTime('terms_accepted_at');
            $table->dateTime('decided_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('run_registrations');
        Schema::dropIfExists('hosted_runs');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('members');
        Schema::dropIfExists('events');
    }
};
