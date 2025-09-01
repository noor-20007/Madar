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
    public function __construct()
{
    $this->middleware('can:dailyprogress-list')->only('index');
    // $this->middleware('can:dailyprogress-create')->only(['create', 'store']);
    $this->middleware('can:dailyprogress-edit')->only(['edit', 'update']);
    $this->middleware('can:dailyprogress-delete')->only('destroy');
    // $this->middleware('can:employees-permissions')->only('assignPermissions');
}
    /**
     * عرض قائمة التقدم اليومي مع الفلترة
     */
  public function index(Request $request)
    {
        $user = Auth::user();
        $query = DailyProgress::with(['project', 'projectItem.workItem', 'employee']);

        // لو الموظف مش أدمن -> يقيد العرض على سجلاته هو فقط
        if (!$user->hasRole('admin')) {
            $employee = Employee::where('user_id', $user->id)->first();
            if ($employee) {
                // يجيب بس التقدم بتاعه
                $query->where('employee_id', $employee->id);
                // يجيب بس المشاريع المرتبط بيها
                $projects = $employee->projects()->select('projects.id', 'projects.name')->get();
            } else {
                $projects = collect(); // لو الموظف مش مربوط
            }
        } else {
            // الأدمن يشوف كل المشاريع
            $projects = Project::select('id', 'name')->get();
        }

        // فلترة التاريخ
        if ($request->filled('progress_date')) {
            $query->whereDate('progress_date', $request->progress_date);
        } elseif (!$request->boolean('view_all')) {
            $query->whereDate('progress_date', today());
        }

        // فلترة المشروع
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // ترتيب + paginate مع المحافظة على query string
        $dailyProgress = $query->orderBy('progress_date', 'desc')
                               ->paginate(10)
                               ->withQueryString();

        return view('daily-progress.index', compact('dailyProgress', 'projects'));
    }



    /**
     * فورم إنشاء تقرير يومي جديد
     */
    public function create()
    {
        $user = Auth::user();
        $projects = collect();

        if ($user && $user->employee) {
            $projects = $user->employee->projects()->select('projects.id', 'projects.name')->get();
        }

        return view('daily-progress.create', compact('projects'));
    }

    /**
     * حفظ تقرير يومي جديد
     */

public function store(Request $request)
{
    $validated = $request->validate([
        'project_id'   => 'required|exists:projects,id',
        'progress_date'=> 'required|date',
        'quantities'   => 'required|array',
        'quantities.*' => 'required|numeric|min:0',
        'notes'        => 'nullable|string'
    ]);

    $employee = Employee::where('user_id', Auth::id())->first();
    if (!$employee) {
        return back()->withErrors(['msg' => 'الموظف غير مرتبط بهذا المستخدم']);
    }

    foreach ($validated['quantities'] as $itemId => $qty) {
        $item = ProjectItem::find($itemId);
        if (!$item) continue;

        $newCompleted = $item->completed_quantity + $qty;
        $completionPercentage = $item->total_quantity > 0
            ? min(100, round(($newCompleted / $item->total_quantity) * 100, 2))
            : 0;

        DailyProgress::create([
            'project_id'            => $validated['project_id'],
            'project_item_id'       => $itemId,
            'progress_date'         => $validated['progress_date'],
            'quantity'              => $qty,
            'notes'                 => $validated['notes'] ?? null,
            'employee_id'           => $employee->id,
            'completion_percentage' => $completionPercentage
        ]);

        $item->update([
            'completed_quantity'    => $newCompleted,
            'completion_percentage' => $completionPercentage
        ]);
    }

    // ✅ التحقق من الصلاحية
    if (Auth::user()->can('can:dailyprogress-list')) {
        return redirect()->route('daily-progress.index')
            ->with('success', 'تم تسجيل التقدم اليومي بنجاح');
    }

    // لو معندوش صلاحية → يفضل في نفس الصفحة
    return back()->with('success', 'تم تسجيل التقدم اليومي بنجاح');
}


    /**
     * فورم تعديل تقرير
     */
public function edit(DailyProgress $dailyProgress)
{
    // كل المشاريع
    $projects = Project::select('id', 'name')->get();

    // كل الموظفين
    $employees = Employee::select('id', 'name')->get();

    // كل البنود (مربوطة بالمشاريع)
    $projectItems = $dailyProgress->project
                    ? $dailyProgress->project->items()->with('workItem')->get()
                    : collect();

    return view('daily-progress.edit', compact('dailyProgress', 'projects', 'employees', 'projectItems'));
}

    /**
     * تحديث تقرير يومي
     */
    public function update(Request $request, DailyProgress $dailyProgress)
    {
        $validated = $request->validate([
            'quantity'      => 'required|numeric|min:0',
            'progress_date' => 'required|date',
            'notes'         => 'nullable|string'
        ]);

        $item = $dailyProgress->projectItem;
        $diff = $request->quantity - $dailyProgress->quantity;

        $newCompleted = $item->completed_quantity + $diff;
        $completionPercentage = $item->total_quantity > 0
            ? min(100, round(($newCompleted / $item->total_quantity) * 100, 2))
            : 0;

        $dailyProgress->update(array_merge($validated, [
            'completion_percentage' => $completionPercentage
        ]));

        $item->update([
            'completed_quantity'    => $newCompleted,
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
