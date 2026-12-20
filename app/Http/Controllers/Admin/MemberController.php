<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MemberRequest;
use App\Models\Member;
use App\Services\ImageStore;
use App\Services\SortOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MemberController extends Controller
{
    public function __construct(private readonly ImageStore $images) {}

    public function index(): Response
    {
        return Inertia::render('admin/members/Index', [
            'members' => Member::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/members/Form', ['member' => null]);
    }

    public function store(MemberRequest $request): RedirectResponse
    {
        Member::query()->create([
            ...$request->safe()->only(['name', 'role']),
            'image_path' => $this->uploadedPath($request),
            'sort_order' => (int) Member::query()->max('sort_order') + 1,
        ]);

        return $this->done('admin.members.index', 'Mitglied angelegt.');
    }

    public function edit(Member $member): Response
    {
        return Inertia::render('admin/members/Form', ['member' => $member]);
    }

    public function update(MemberRequest $request, Member $member): RedirectResponse
    {
        $old = $member->image_path;
        $new = $this->uploadedPath($request) ?? ($request->boolean('remove_image') ? null : $old);

        $member->update([...$request->safe()->only(['name', 'role']), 'image_path' => $new]);

        if ($old !== $new) {
            $this->images->delete($old);
        }

        return $this->done('admin.members.index', 'Mitglied gespeichert.');
    }

    public function reorder(Request $request): RedirectResponse
    {
        SortOrder::save($request, Member::class);

        return $this->done('admin.members.index', 'Reihenfolge gespeichert.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();
        $this->images->delete($member->image_path);

        return $this->done('admin.members.index', 'Mitglied gelöscht.');
    }

    private function uploadedPath(MemberRequest $request): ?string
    {
        $file = $request->file('image');

        return $file ? $this->images->store($file, 'members', 1000)['path'] : null;
    }
}
