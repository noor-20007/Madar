<?php
namespace App\Http\Controllers;

use App\Models\DailyProgress;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\Employee;
use Illuminate\Http\Request;

class DailyProgressController extends Controller
{
    // API: Get executed quantity today for a project item and date
    public function executedToday(Request $request)
    {
        $request->validate([
            'project_item_id' => 'required|exists:project_items,id',
            'date' => 'required|date',
        ]);
        $executedToday = DailyProgress::where('project_item_id', $request->project_item_id)
            ->where('progress_date', $request->date)
            ->sum('quantity');
        return response()->json(['executed_today' => $executedToday]);
    }
    public function index()
    {
        $progress = DailyProgress::with(['project', 'employee', 'projectItem.workItem'])
            ->latest()
            ->get();
            
        return view('daily-progress.index', compact('progress'));
    }

    public function create()
    {
        $projects = Project::with('items.workItem')->active()->get();
        $employees = Employee::all();
        return view('daily-progress.create', compact('projects', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'project_item_id' => 'required|exists:project_items,id',
            'employee_id' => 'required|exists:employees,id',
            'progress_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        // حساب النسب المئوية
        $item = ProjectItem::find($request->project_item_id);
        $newCompleted = $item->completed_quantity + $request->quantity;
        $completionPercentage = min(100, round(($newCompleted / $item->total_quantity) * 100, 2));

        // إنشاء التسجيل
        DailyProgress::create(array_merge($validated, [
            'completion_percentage' => $completionPercentage
        ]));

        // تحديث بند المشروع
        $item->update([
            'completed_quantity' => $newCompleted,
            'completion_percentage' => $completionPercentage
        ]);

        return redirect()->route('projects.show', $request->project_id)
            ->with('success', 'تم تسجيل التقدم اليومي بنجاح');
    }

    public function show(DailyProgress $dailyProgress)
    {
        return view('daily-progress.show', compact('dailyProgress'));
    }

    public function edit(DailyProgress $dailyProgress)
    {
        $projects = Project::with('items.workItem')->active()->get();
        $employees = Employee::all();
        return view('daily-progress.edit', compact('dailyProgress', 'projects', 'employees'));
    }

    public function update(Request $request, DailyProgress $dailyProgress)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0',
            'progress_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        // حساب الفرق وتحديث البند
        $diff = $request->quantity - $dailyProgress->quantity;
        $item = $dailyProgress->projectItem;
        $newCompleted = $item->completed_quantity + $diff;
        $completionPercentage = min(100, round(($newCompleted / $item->total_quantity) * 100, 2));

        $dailyProgress->update(array_merge($validated, [
            'completion_percentage' => $completionPercentage
        ]));

        $item->update([
            'completed_quantity' => $newCompleted,
            'completion_percentage' => $completionPercentage
        ]);

        return redirect()->route('projects.show', $dailyProgress->project_id)
            ->with('success', 'تم تحديث التقدم اليومي بنجاح');
    }

    public function destroy(DailyProgress $dailyProgress)
    {
        $projectId = $dailyProgress->project_id;
        
        // استرجاع الكمية من البند
        $item = $dailyProgress->projectItem;
        $item->decrement('completed_quantity', $dailyProgress->quantity);
        
        // إعادة حساب النسبة
        $completionPercentage = round(($item->completed_quantity / $item->total_quantity) * 100, 2);
        $item->update(['completion_percentage' => $completionPercentage]);
        
        $dailyProgress->delete();

        return redirect()->route('projects.show', $projectId)
            ->with('success', 'تم حذف التسجيل اليومي بنجاح');
    }
}