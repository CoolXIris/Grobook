<?php

namespace App\Http\Controllers;

use App\Models\ChecklistItem;
use App\Models\ChecklistSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChecklistItemController extends Controller
{
    public function index(): View
    {
        $sections = ChecklistSection::orderBy('position')
            ->with(['items'])
            ->get();

        return view('checklist.index', ['sections' => $sections]);
    }

    public function create(Request $request): View
    {
        return view('checklist.form', [
            'item' => new ChecklistItem([
                'checklist_section_id' => $request->integer('section') ?: null,
                'number' => (int) ChecklistItem::max('number') + 1,
                'is_active' => true,
            ]),
            'sections' => ChecklistSection::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data): void {
            $targetNumber = (int) $data['number'];

            ChecklistItem::where('number', '>=', $targetNumber)->increment('number');
            ChecklistItem::where('number', '>', $targetNumber)->update(['position' => DB::raw('number')]);

            ChecklistItem::create($data);
        });

        return redirect()->route('checklist-items.index')->with('success', 'Butir pemeriksaan berhasil ditambahkan.');
    }

    public function edit(ChecklistItem $checklistItem): View
    {
        return view('checklist.form', [
            'item' => $checklistItem,
            'sections' => ChecklistSection::orderBy('position')->get(),
        ]);
    }

    public function update(Request $request, ChecklistItem $checklistItem): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($checklistItem, $data): void {
            $oldNumber = (int) $checklistItem->number;
            $newNumber = (int) $data['number'];

            if ($newNumber < $oldNumber) {
                ChecklistItem::where('id', '!=', $checklistItem->id)
                    ->where('number', '>=', $newNumber)
                    ->where('number', '<', $oldNumber)
                    ->increment('number');
                ChecklistItem::where('id', '!=', $checklistItem->id)
                    ->where('number', '>', $newNumber)
                    ->where('number', '<=', $oldNumber)
                    ->update(['position' => DB::raw('number')]);
            } elseif ($newNumber > $oldNumber) {
                ChecklistItem::where('id', '!=', $checklistItem->id)
                    ->where('number', '>', $oldNumber)
                    ->where('number', '<=', $newNumber)
                    ->decrement('number');
                ChecklistItem::where('id', '!=', $checklistItem->id)
                    ->where('number', '>=', $oldNumber)
                    ->where('number', '<', $newNumber)
                    ->update(['position' => DB::raw('number')]);
            }

            $checklistItem->update($data);
        });

        return redirect()->route('checklist-items.index')->with('success', 'Butir pemeriksaan berhasil diperbarui.');
    }

    public function destroy(ChecklistItem $checklistItem): RedirectResponse
    {
        DB::transaction(function () use ($checklistItem): void {
            $deletedNumber = (int) $checklistItem->number;
            $checklistItem->answers()->delete();
            $checklistItem->delete();

            ChecklistItem::where('number', '>', $deletedNumber)->decrement('number');
            ChecklistItem::where('number', '>=', $deletedNumber)->update(['position' => DB::raw('number')]);
        });

        return redirect()->route('checklist-items.index')->with('success', 'Butir pemeriksaan berhasil dihapus.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'section_id' => ['required', 'integer', 'exists:checklist_sections,id'],
            'item_ids' => ['required', 'array', 'min:1'],
            'item_ids.*' => ['required', 'integer', 'exists:checklist_items,id'],
        ]);

        $itemIds = array_values(array_unique(array_map('intval', $data['item_ids'])));

        $numbersMap = DB::transaction(function () use ($data, $itemIds): array {
            $items = ChecklistItem::where('checklist_section_id', $data['section_id'])
                ->whereIn('id', $itemIds)
                ->get()
                ->keyBy('id');

            $sortedNumbers = $items->pluck('number')->map(fn ($n) => (int) $n)->sort()->values()->all();
            $result = [];

            foreach ($itemIds as $index => $id) {
                if (! $items->has($id) || ! isset($sortedNumbers[$index])) {
                    continue;
                }

                $newNumber = $sortedNumbers[$index];
                $items->get($id)->update([
                    'number' => $newNumber,
                    'position' => $newNumber,
                ]);
                $result[$id] = $newNumber;
            }

            return $result;
        });

        return response()->json([
            'ok' => true,
            'numbers' => $numbersMap,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'checklist_section_id' => ['required', 'exists:checklist_sections,id'],
            'number' => ['required', 'integer', 'min:1', 'max:999'],
            'group_label' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['position'] = (int) $data['number'];
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
