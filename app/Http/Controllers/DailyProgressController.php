<?php

namespace App\Http\Controllers;

use App\Models\DailyProgress;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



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



    public function create()
    {
        $user = Auth::user();

        // if (!$user || !$user->employee) {
        //     abort(403, 'المستخدم غير مرتبط بموظف');
        // }

$projects = collect(); // Collection فاضية

if ($user && $user->employee) {
    $projects = $user->employee->projects()
        ->select('projects.id', 'projects.name')
        ->get();
}
        $employees = \App\Models\Employee::select('id', 'name')->get();

        return view('daily-progress.create', compact('projects', 'employees'));
    }



    public function store(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'project_item_id' => 'required|exists:project_items,id',
            'progress_date' => 'required|date',
            'quantity' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        // جلب الموظف المرتبط بالمستخدم الحالي
        $employee = Employee::where('user_id', Auth::id())->first();

        if (!$employee) {
            return back()->withErrors(['msg' => 'الموظف غير مرتبط بهذا المستخدم']);
        }

        // حساب النسب المئوية
        $item = ProjectItem::find($validated['project_item_id']);
        $newCompleted = $item->completed_quantity + $validated['quantity'];
        $completionPercentage = min(100, round(($newCompleted / $item->total_quantity) * 100, 2));

        // إنشاء التسجيل
        DailyProgress::create([
            'project_id' => $validated['project_id'],
            'project_item_id' => $validated['project_item_id'],
            'progress_date' => $validated['progress_date'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'] ?? null,
            'employee_id' => $employee->id,
            'completion_percentage' => $completionPercentage
        ]);

        // تحديث بند المشروع
        $item->update([
            'completed_quantity' => $newCompleted,
            'completion_percentage' => $completionPercentage
        ]);

        return redirect()->route('dashboard', $validated['project_id'])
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
