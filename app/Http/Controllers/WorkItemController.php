<?php

namespace App\Http\Controllers;

use App\Models\WorkItem;
use Illuminate\Http\Request;

class WorkItemController extends Controller
{
    public function index()
    {
        $workItems = WorkItem::latest()->get();
        return view('work-items.index', compact('workItems'));
    }

    public function create()
    {
        return view('work-items.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
             'expected_quantity_per_day' => 'nullable|integer|min:0',
            'description' => 'nullable|string'
        ]);

        WorkItem::create($request->all());

        return redirect()->route('work-items.index')
            ->with('success', 'تم إضافة بند العمل بنجاح');
    }

    public function show(WorkItem $workItem)
    {
        return view('work-items.show', compact('workItem'));
    }

    public function edit(WorkItem $workItem)
    {
        return view('work-items.edit', compact('workItem'));
    }

    public function update(Request $request, WorkItem $workItem)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
             'expected_quantity_per_day' => 'nullable|integer|min:0',
            'description' => 'nullable|string']);

        $workItem->update($request->all());

        return redirect()->route('work-items.index')
            ->with('success', 'تم تحديث بند العمل بنجاح');
    }

    public function destroy(WorkItem $workItem)
    {
        $workItem->delete();

        return redirect()->route('work-items.index')
            ->with('success', 'تم حذف بند العمل بنجاح');
    }
}
