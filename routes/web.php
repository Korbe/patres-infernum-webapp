<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RunRegistrationController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\RecordPageView;
use Illuminate\Support\Facades\Route;

Route::middleware(RecordPageView::class)->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('termine', EventController::class)->name('events');
    Route::get('mitglieder', MemberController::class)->name('members');
    Route::get('galerie', GalleryController::class)->name('gallery');
    Route::redirect('gallerie', '/galerie', 301);
    Route::get('news', [PostController::class, 'index'])->name('news.index');
    Route::get('news/{post:slug}', [PostController::class, 'show'])->name('news.show');

    Route::get('laufanmeldung', [RunRegistrationController::class, 'current'])->name('registration.current');
    Route::get('laufanmeldung/{run:slug}', [RunRegistrationController::class, 'show'])->name('registration.show');
    Route::post('laufanmeldung/{run:slug}', [RunRegistrationController::class, 'store'])
        ->middleware('throttle:20,60')
        ->name('registration.store');
    Route::get('laufanmeldung/{run:slug}/danke', [RunRegistrationController::class, 'thanks'])->name('registration.thanks');

    Route::inertia('impressum', 'legal/Imprint')->name('imprint');
    Route::inertia('datenschutz', 'legal/Privacy')->name('privacy');
});

Route::controller(SeoController::class)->group(function () {
    Route::get('sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('robots.txt', 'robots')->name('robots');
    Route::get('llms.txt', 'llms')->name('llms');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', Admin\DashboardController::class)->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('statistik', Admin\StatisticsController::class)->name('statistics');
        Route::resource('termine', Admin\EventController::class)
            ->except('show')->parameters(['termine' => 'event'])->names('events');
        Route::put('mitglieder/reihenfolge', [Admin\MemberController::class, 'reorder'])->name('members.reorder');
        Route::resource('mitglieder', Admin\MemberController::class)
            ->except('show')->parameters(['mitglieder' => 'member'])->names('members');
        Route::resource('news', Admin\PostController::class)
            ->except('show')->parameters(['news' => 'post'])->names('posts');
        Route::put('galerie/reihenfolge', [Admin\GalleryController::class, 'reorder'])->name('gallery.reorder');
        Route::resource('galerie', Admin\GalleryController::class)
            ->only(['index', 'store', 'update', 'destroy'])->parameters(['galerie' => 'image'])->names('gallery');
        Route::resource('eigene-laeufe', Admin\HostedRunController::class)
            ->except('show')->parameters(['eigene-laeufe' => 'run'])->names('runs');
        Route::delete('eigene-laeufe/{run}/teilnehmerlisten', [Admin\HostedRunController::class, 'destroyParticipantLists'])
            ->name('runs.participant-lists.destroy');

        Route::controller(Admin\RunRegistrationController::class)->prefix('laufanmeldungen')->name('registrations.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('{registration}', 'show')->name('show');
            Route::post('{registration}/entscheidung', 'decide')->name('decide');
            Route::get('{registration}/teilnehmerliste', 'participantList')->name('participant-list');
            Route::delete('{registration}/teilnehmerliste', 'destroyParticipantList')->name('participant-list.destroy');
            Route::get('{registration}/unterschrift', 'signature')->name('signature');
            Route::delete('{registration}', 'destroy')->name('destroy');
        });
    });
});

require __DIR__.'/settings.php';
