<?php

namespace App\Http\Controllers;

use App\Models\DailyProgress;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DailyProgressController extends Controller
{


public function index(Request $request)
{
    try {
        // البدء بالاستعلام الأساسي مع العلاقات
        $query = DailyProgress::with([
            'project:id,name',
            'projectItem.workItem:id,name',
            'employee:id,name'
        ]);

        // تطبيق الفلتر حسب التاريخ إذا تم تقديمه
        if ($request->has('progress_date') && !empty($request->progress_date)) {
            $query->whereDate('progress_date', $request->progress_date);
        } elseif (!$request->has('view_all')) {
            // إذا لم يتم طلب عرض الكل ولم يتم تحديد تاريخ، اعرض تاريخ اليوم كافتراضي
            $query->whereDate('progress_date', today());
        }

        // إذا لم يكن المستخدم لديه صلاحية view-all-daily-progress، عرض فقط سجلاته
        if (!auth()->user()->can('view-all-daily-progress')) {
            $employee = Employee::where('user_id', Auth::id())->first();
            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                // إذا لم يكن للمستخدم موظف مرتبط، لا تعرض anything
                $query->where('employee_id', -1);
            }
        }
          // جلب المشاريع للاختيار بالفلتر
    $projects = Project::orderBy('name')->get();

        // ترتيب النتائج وجلبها مع التقسيم إلى صفحات
        $dailyProgress = $query->orderBy('progress_date', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('daily-progress.index', compact('dailyProgress' , 'projects'));
    } catch (\Exception $e) {
        Log::error('Error in DailyProgress index: ' . $e->getMessage());
        return back()->withErrors(['msg' => 'حدث خطأ أثناء تحميل البيانات: ' . $e->getMessage()]);
    }
}

    public function create()
    {
        $user = Auth::user();
        $projects = collect();

        if ($user && $user->employee) {
            $projects = $user->employee->projects()->select('projects.id', 'projects.name')->get();
        }

        $employees = Employee::select('id', 'name')->get();

        return view('daily-progress.create', compact('projects', 'employees'));
    }

    /**
     * تخزين تقرير يومي جديد
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'project_id' => 'required|exists:projects,id',
        'progress_date' => 'required|date',
        'quantities' => 'required|array',
        'quantities.*' => 'required|numeric|min:0',
        'notes' => 'nullable|string'
    ]);

    $employee = Employee::where('user_id', Auth::id())->first();
    if (!$employee) {
        return back()->withErrors(['msg' => 'الموظف غير مرتبط بهذا المستخدم']);
    }

    foreach ($validated['quantities'] as $itemId => $qty) {
        // التأكد من وجود البند
        $item = ProjectItem::find($itemId);

        if (!$item) {
            continue; // تخطي إذا لم يوجد البند
        }

        // تحديث الكمية المكتملة للبند
        $newCompleted = $item->completed_quantity + $qty;
        $completionPercentage = $item->total_quantity > 0
            ? min(100, round(($newCompleted / $item->total_quantity) * 100, 2))
            : 0;

        // حفظ التقدم اليومي
        DailyProgress::create([
            'project_id' => $validated['project_id'],
            'project_item_id' => $itemId,
            'progress_date' => $validated['progress_date'],
            'quantity' => $qty,
            'notes' => $validated['notes'] ?? null,
            'employee_id' => $employee->id,
            'completion_percentage' => $completionPercentage
        ]);

        // تحديث البند
        $item->update([
            'completed_quantity' => $newCompleted,
            'completion_percentage' => $completionPercentage
        ]);
    }

    return redirect()->route('daily-progress.index')
        ->with('success', 'تم تسجيل التقدم اليومي بنجاح');
}

    /**
     * تعديل تقرير يومي
     */
    public function edit(DailyProgress $dailyProgress)
    {
        $projects = Project::with('items')->get();
        $employees = Employee::all();
        return view('daily-progress.edit', compact('dailyProgress', 'projects', 'employees'));
    }

    /**
     * تحديث تقرير يومي
     */
    public function update(Request $request, DailyProgress $dailyProgress)
    {
        $validated = $request->validate([
            'quantity' => 'required|numeric|min:0',
            'progress_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $item = $dailyProgress->projectItem;

        // الفرق بين الكمية الجديدة والقديمة
        $diff = $request->quantity - $dailyProgress->quantity;

        // تحديث الكمية المكتملة للنسبة
        $newCompleted = $item->completed_quantity + $diff;
        $completionPercentage = $item->total_quantity > 0
            ? min(100, round(($newCompleted / $item->total_quantity) * 100, 2))
            : 0;

        // تحديث سجل التقدم اليومي
        $dailyProgress->update(array_merge($validated, [
            'completion_percentage' => $completionPercentage
        ]));

        // تحديث البند
        $item->update([
            'completed_quantity' => $newCompleted,
            'completion_percentage' => $completionPercentage
        ]);

        return redirect()->route('daily-progress.index')
            ->with('success', 'تم تحديث التقدم اليومي بنجاح');
    }

    /**
     * حذف تقرير يومي
     */
    public function destroy(DailyProgress $dailyProgress)
    {
        $item = $dailyProgress->projectItem;

        // تعديل الكمية المكتملة عند الحذف
        $item->decrement('completed_quantity', $dailyProgress->quantity);

        $completionPercentage = $item->total_quantity > 0
            ? round(($item->completed_quantity / $item->total_quantity) * 100, 2)
            : 0;

        $item->update(['completion_percentage' => $completionPercentage]);

        $dailyProgress->delete();

        return redirect()->route('daily-progress.index')
            ->with('success', 'تم حذف التسجيل اليومي بنجاح');
    }
}
