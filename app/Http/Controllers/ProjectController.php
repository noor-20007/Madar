<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;
use App\Models\WorkItem;
use App\Models\ProjectItem;
use App\Models\Employee;
use App\Models\ProjectTemplate;
use Illuminate\Http\Request;
use App\Models\ProjectType;

use Carbon\Carbon;

class ProjectController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:projects-list')->only('index');
        $this->middleware('can:projects-create')->only(['create','store']);
        $this->middleware('can:projects-edit')->only(['edit','update']);
        $this->middleware('can:projects-delete')->only('destroy');
        $this->middleware('can:projects-view')->only('show');
        // $this->middleware('can:projects-progress')->only('progress');
    }

public function index()
{
  if (
    Auth::user()->hasRole('admin') ||
    Auth::user()->hasRole('manager') ||
    Auth::user()->can('projects-view-all') // صلاحية عامة لمشاهدة كل المشاريع
) {
    $projects = Project::with('client')
        ->withCount('items')
        ->latest()
        ->get();
} else {
    $employee = Auth::user()->employee;

    if (!$employee) {
        $projects = collect();
    } else {
        $projects = Project::whereHas('employees', function($query) use ($employee) {
                $query->where('employee_id', $employee->id);
            })
            ->with('client')
            ->withCount('items')
            ->latest()
            ->get();
    }
}

    return view('projects.index', compact('projects'));
}
    public function create()
    {
        $clients = Client::all();
        $workItems = WorkItem::all();
        $employees = Employee::all();
        $templates = ProjectTemplate::with(['items.workItem'])->get();
        $projectTypes = ProjectType::all();

        $templates = $templates->map(function ($template) {
            return [
                'id' => $template->id,
                'name' => $template->name,
                'items' => $template->items->map(function ($it) {
                    return [
                        'work_item_id' => $it->work_item_id,
                        'name' => $it->workItem?->name ?? 'غير محدد',
                        'unit' => $it->workItem?->unit ?? '',
                        'default_quantity' => $it->default_quantity,
                    ];
                })->values(),
            ];
        });

        return view('projects.create', compact('clients', 'workItems', 'employees', 'templates', 'projectTypes'));
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'client_id' => 'required|exists:clients,id',
        'start_date' => 'required|date',
        'project_type' => 'nullable|string|max:255',
        'status' => 'required|in:active,completed,pending',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'working_zone' => 'required|string|max:255',
        'items' => 'required|array|min:1',
        'items.*.work_item_id' => 'required|exists:work_items,id',
        'items.*.total_quantity' => 'required|numeric|min:0.01',
        'items.*.estimated_daily_qty' => 'required|numeric|min:0.01',
        'project_type_id' => 'required|exists:project_types,id',
        'working_days' => 'required|integer|min:1|max:7',
        'daily_work_hours' => 'required|integer|min:1|max:24',
        'holidays' => 'nullable|integer|min:0',
        'employees' => 'required|array',
        'employees.*' => 'exists:employees,id',
    ]);

    // حساب تاريخ الانتهاء بناءً على أطول بند
    $maxDuration = 0;
    foreach ($validated['items'] as $item) {
        $duration = ceil($item['total_quantity'] / $item['estimated_daily_qty']);
        if ($duration > $maxDuration) {
            $maxDuration = $duration;
        }
    }

    $endDate = $maxDuration > 0
        ? Carbon::parse($validated['start_date'])->addDays($maxDuration)
        : null;

    // إنشاء المشروع
    $project = Project::create([
        'name' => $validated['name'],
        'description' => $validated['description'] ?? null,
        'client_id' => $validated['client_id'],
        'start_date' => $validated['start_date'],
        'end_date' => $endDate,
        'status' => $validated['status'],
        'working_zone' => $validated['working_zone'],
        'project_type_id' => $validated['project_type_id'],
        'working_days' => $validated['working_days'],
        'daily_work_hours' => $validated['daily_work_hours'],
        'holidays' => $validated['holidays'] ?? 0,
    ]);

    // إضافة بنود المشروع
    foreach ($validated['items'] as $item) {
        $plannedEndDate = Carbon::parse($validated['start_date'])
            ->addDays(ceil($item['total_quantity'] / $item['estimated_daily_qty']));

        $project->items()->create([
            'project_id' => $project->id,
            'work_item_id' => $item['work_item_id'],
            'total_quantity' => $item['total_quantity'],
            'estimated_daily_qty' => $item['estimated_daily_qty'],
            'completed_quantity' => 0,
            'remaining_quantity' => $item['total_quantity'],
            'start_date' => $validated['start_date'],
            'end_date' => $plannedEndDate,
            'planned_end_date' => $plannedEndDate,
        ]);
    }

    // ربط الموظفين بالمشروع
    $project->employees()->sync($validated['employees']);

    return redirect()
        ->route('projects.show', $project->id)
        ->with('success', 'تم إضافة المشروع بنجاح');
}

public function show(Project $project)
{
    // التحقق من أن المستخدم الحالي لديه دور المدير أو الإدمن أو صلاحية عرض كل المشاريع
    if (
        !(Auth::user()->hasRole('admin') ||
          Auth::user()->hasRole('manager') ||
          Auth::user()->can('projects-view-all'))
    ) {
        $employee = Auth::user()->employee;

        // التحقق إذا كان المستخدم له موظف مرتبط
        if (!$employee) {
            abort(403, 'لا يوجد موظف مرتبط بحسابك');
        }

        if (!$project->employees->contains($employee->id)) {
            abort(403, 'غير مصرح لك بالوصول إلى هذا المشروع');
        }
    }

    // تحميل العلاقات المرتبطة
    $project->load([
        'client' => function ($query) {
            $query->withDefault([
                'name' => 'عميل غير معروف'
            ]);
        },
        'items.workItem' => function ($query) {
            $query->withDefault([
                'name' => 'عنصر عمل غير معروف'
            ]);
        },
        'items' => function ($query) {
            $query->withSum('dailyProgress', 'quantity');
        },
        'items.dailyProgress' => function ($query) {
            $query->orderBy('progress_date', 'desc')
                ->limit(5)
                ->with(['employee' => function ($q) {
                    $q->withDefault([
                        'name' => 'موظف غير معروف'
                    ]);
                }]);
        },
        'dailyProgress.employee' => function ($query) {
            $query->withDefault([
                'name' => 'موظف غير معروف'
            ]);
        }
    ]);

    // حساب نسب الإنجاز
    $totalQuantity = 0;
    $totalCompleted = 0;

    foreach ($project->items as $item) {
        $item->completed_quantity = $item->daily_progress_sum_quantity ?? 0;
        $item->remaining_quantity = $item->total_quantity - $item->completed_quantity;

        // حساب نسبة الإنجاز
        $completionPercentage = $item->total_quantity > 0
            ? ($item->completed_quantity / $item->total_quantity) * 100
            : 0;

        $item->completion_percentage = $completionPercentage;

        $totalQuantity += $item->total_quantity;
        $totalCompleted += $item->completed_quantity;
    }

    $overallProgress = $totalQuantity > 0
        ? ($totalCompleted / $totalQuantity) * 100
        : 0;

    // جلب الموظفين
    $employees = Employee::all();

    if ($employees->isEmpty()) {
        $employees = collect([new Employee(['name' => 'لا يوجد موظفين'])]);
    }

    return view('projects.show', compact('project', 'employees', 'overallProgress'));
}

    public function edit(Project $project)
    {
        $initialItems = $project->items->map(function($item) {
            return [
                'work_item_id' => $item->work_item_id,
                'total_quantity' => $item->total_quantity,
                'name' => $item->workItem->name,
                'unit' => $item->workItem->unit,
            ];
        })->values()->all();

        $project->load('items.workItem', 'employees');
        $clients = Client::all();
        $workItems = WorkItem::all();
        $employees = Employee::all();
        $templates = ProjectTemplate::all();
        $projectTypes = ProjectType::all();

        return view('projects.edit', compact(
            'project',
            'clients',
            'workItems',
            'employees',
            'templates',
            'initialItems',
            'projectTypes'
        ));
    }

public function update(Request $request, Project $project)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'client_id' => 'required|exists:clients,id',
        'status' => 'required|in:active,completed,pending',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'working_zone' => 'required|string|max:255',
        'project_type' => 'nullable|string|max:255',
        'items' => 'required|array|min:1',
        'items.*.work_item_id' => 'required|exists:work_items,id',
        'items.*.total_quantity' => 'required|numeric|min:0.01',
        'project_type_id' => 'required|exists:project_types,id',

    ]);

    // تحديث بيانات المشروع
    $project->update([
        'name' => $validated['name'],
        'description' => $validated['description'],
        'client_id' => $validated['client_id'],
        'status' => $validated['status'],
        'start_date' => $validated['start_date'],
        'end_date' => $validated['end_date'],
        'working_zone' => $validated['working_zone'],
        'project_type_id' => $validated['project_type_id'], // ✅ أهو اللي ناقص
    ]);

    // تحديث الموظفين المرتبطين
    if ($request->has('employees')) {
        $project->employees()->sync($request->employees);
    }

    // البنود الحالية في المشروع
    $existingItems = $project->items->keyBy('work_item_id');

    $startDate = $validated['start_date'];
    $endDate = $validated['end_date'];
    $days = $startDate && $endDate
        ? Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1
        : 1;

    // تحديث أو إضافة البنود
    foreach ($request->items as $item) {
        $dailyQuantity = $item['total_quantity'] / max($days, 1);

        if ($existingItems->has($item['work_item_id'])) {
            // تحديث البند الموجود
            $existingItems[$item['work_item_id']]->update([
                'total_quantity' => $item['total_quantity'],
                'start_date' => $startDate,
                'end_date' => $endDate,
                'daily_quantity' => round($dailyQuantity, 2),
            ]);
        } else {
            // إضافة بند جديد
            ProjectItem::create([
                'project_id' => $project->id,
                'work_item_id' => $item['work_item_id'],
                'total_quantity' => $item['total_quantity'],
                'completed_quantity' => 0,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'daily_quantity' => round($dailyQuantity, 2),
            ]);
        }
    }

    // حذف البنود اللي اتشالت من الفورم
    $project->items()
        ->whereNotIn('work_item_id', collect($request->items)->pluck('work_item_id'))
        ->delete();

    return redirect()
        ->route('projects.show', $project->id)
        ->with('success', 'تم تحديث المشروع بنجاح');
}

    public function destroy(Project $project)
    {
        // Start database transaction
        DB::beginTransaction();

        try {
            // Delete all related daily progress records first
            $project->items()->each(function($item) {
                if (method_exists($item, 'dailyProgress')) {
                    $item->dailyProgress()->delete();
                }
                $item->delete();
            });

            // Then delete the project
            $project->delete();

            // Commit transaction if all deletions succeeded
            DB::commit();

            return redirect()
                ->route('projects.index')
                ->with('success', 'تم حذف المشروع وكل البيانات المرتبطة به بنجاح');

        } catch (\Exception $e) {
            // Rollback transaction if any error occurs
            DB::rollBack();

            return back()
                ->with('error', 'حدث خطأ أثناء الحذف: '.$e->getMessage());
        }
    }

    public function exportExcel(Project $project)
    {
        // سيتم تنفيذه لاحقاً
    }

    public function exportPDF(Project $project)
    {
        // سيتم تنفيذه لاحقاً
    }

public function progress(Project $project, Request $request)
{
    // التحقق من الصلاحيات أولاًتراضية
    $fromDate = $request->input('from_date', Carbon::today()->subWeek()->format('Y-m-d'));
    $toDate = $request->input('to_date', Carbon::today()->format('Y-m-d'));

    // تحميل المشروع مع العناصر المرتبطة فقط
    $project->load(['client', 'items.workItem']);

    // تحميل التقدم اليومي مع فلترة حسب التاريخ
    $project->items->each(function ($item) use ($fromDate, $toDate) {
        // التقدم السابق (قبل from_date)
        $item->previous_progress = $item->dailyProgress()
            ->where('progress_date', '<', $fromDate)
            ->sum('quantity');

        // التقدم خلال الفترة المحددة
        $item->period_progress = $item->dailyProgress()
            ->whereBetween('progress_date', [$fromDate, $toDate])
            ->sum('quantity');

        // التقدم الكلي
        $item->total_completed = $item->previous_progress + $item->period_progress;

        // نسبة الإنجاز
        $item->progress_percentage = $item->total_quantity > 0
            ? round(($item->total_completed / $item->total_quantity) * 100, 2)
            : 0;
    });

    // حساب التقدم العام للمشروع
    $totalProjectQuantity = $project->items->sum('total_quantity');
    $totalCompletedQuantity = $project->items->sum('total_completed');
    $projectProgress = $totalProjectQuantity > 0
        ? round(($totalCompletedQuantity / $totalProjectQuantity) * 100, 2)
        : 0;

    return view('projects.progress', compact('project', 'projectProgress', 'fromDate', 'toDate'));
}

}
