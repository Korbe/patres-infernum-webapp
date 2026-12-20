<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SortOrder
{
    /**
     * Speichert die per Drag-and-drop gewählte Reihenfolge. Einträge, die inzwischen neu dazugekommen sind
     * und deshalb in der Liste fehlen, landen dort, wo neue Einträge sonst auch stehen.
     *
     * @param  class-string<Model>  $model
     */
    public static function save(Request $request, string $model, bool $newFirst = false): void
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'list'],
            'ids.*' => ['integer', 'distinct', Rule::exists($model, 'id')],
        ])['ids'];

        DB::transaction(function () use ($ids, $model, $newFirst): void {
            $missing = $model::query()->whereNotIn('id', $ids)->orderBy('sort_order')->orderBy('id')->pluck('id')->all();

            foreach ($newFirst ? [...$missing, ...$ids] : [...$ids, ...$missing] as $position => $id) {
                $model::query()->whereKey($id)->update(['sort_order' => $position + 1]);
            }
        });
    }
}
