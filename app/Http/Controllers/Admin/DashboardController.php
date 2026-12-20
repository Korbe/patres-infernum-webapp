<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\GalleryImage;
use App\Models\HostedRun;
use App\Models\Member;
use App\Models\Post;
use App\Models\RunRegistration;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'counts' => [
                'events' => Event::query()->upcoming()->count(),
                'members' => Member::query()->count(),
                'images' => GalleryImage::query()->count(),
                'posts' => Post::query()->count(),
            ],
            'openRegistrations' => RunRegistration::query()->where('status', RegistrationStatus::New)
                ->with('hostedRun:id,title,takes_place_at')->latest()->limit(8)
                ->get(['id', 'club_name', 'participants_count', 'hosted_run_id', 'created_at']),
            'upcoming' => Event::query()->upcoming()->orderBy('starts_on')->limit(5)->get(),
            'run' => HostedRun::current(),
        ]);
    }
}
