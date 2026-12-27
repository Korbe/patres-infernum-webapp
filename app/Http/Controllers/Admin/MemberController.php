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
    private const NO_IMAGE = ['image_path' => null, 'thumb_path' => null];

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
            ...$this->uploadedImage($request) ?? self::NO_IMAGE,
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
        $old = $member->only(['image_path', 'thumb_path']);
        $new = $this->uploadedImage($request) ?? ($request->boolean('remove_image') ? self::NO_IMAGE : $old);

        $member->update([...$request->safe()->only(['name', 'role']), ...$new]);

        if ($old !== $new) {
            $this->images->delete(...array_values($old));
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
        $this->images->delete($member->image_path, $member->thumb_path);

        return $this->done('admin.members.index', 'Mitglied gelöscht.');
    }

    /**
     * @return array{image_path: string, thumb_path: string}|null
     */
    private function uploadedImage(MemberRequest $request): ?array
    {
        $file = $request->file('image');

        if (! $file) {
            return null;
        }

        $stored = $this->images->storeWithThumbnail($file, 'members');

        return ['image_path' => $stored['path'], 'thumb_path' => $stored['thumb_path']];
    }
}
