<?php

namespace App\Http\Controllers;

use App\Models\WorkItem;
use Illuminate\Http\Request;
use App\Models\WorkItemCategory;

class WorkItemController extends Controller
{
    public function index()
    {
        $workItems = WorkItem::with('category')->orderBy('order')->get();
        return view('work-items.index', compact('workItems'));
    }

    public function reorder(Request $request)
{
    $items = $request->order;

    foreach ($items as $item) {
        \App\Models\WorkItem::where('id', $item['id'])->update(['order' => $item['position']]);
    }

    return response()->json(['success' => true]);
}

    public function create()
    {
    $categories = WorkItemCategory::all();
        return view('work-items.create', compact('categories'));
    }

    public function store(Request $request)
    {
     $request->validate([
        'name' => 'required|string|max:255',
         'unit' => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:work_item_categories,id',
        ]);

    WorkItem::create($request->only(['name', 'unit', 'description', 'category_id']));

        return redirect()->route('work-items.index')
            ->with('success', 'Work item added successfully');
    }

    public function show(WorkItem $workItem)
    {
        return view('work-items.show', compact('workItem'));
    }

    public function edit(WorkItem $workItem)
    {
           $categories = WorkItemCategory::all();
        return view('work-items.edit', compact('workItem', 'categories'));
    }

    public function update(Request $request, WorkItem $workItem)
    {
     $request->validate([
        'name' => 'required|string|max:255',
         'unit' => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'required|exists:work_item_categories,id',
        ]);

        $workItem->update($request->all());

        return redirect()->route('work-items.index')
            ->with('success', 'Work item updated successfully');
    }

    public function destroy(WorkItem $workItem)
    {
        $workItem->delete();

        return redirect()->route('work-items.index')
            ->with('success', 'تم حذف بند العمل بنجاح');
    }
}
