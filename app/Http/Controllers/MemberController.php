<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Inertia\Inertia;
use Inertia\Response;

class MemberController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Members', [
            'members' => Member::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }
}
