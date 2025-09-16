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
use Carbon\Traits\Boundaries;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{







public function export(Project $project, Request $request)
{
    try {
        $toDate = $request->input('to_date', Carbon::today()->format('Y-m-d'));
        $fromDate = $request->input('from_date', Carbon::parse($toDate)->subWeek()->format('Y-m-d'));

        // Load data with relationships
        $project->load(['client', 'items.workItem', 'items.dailyProgress']);

        // Calculate progress for each item
        $project->items->each(function ($item) use ($fromDate, $toDate, $project) {
            // Progress during the specified period
            $item->period_progress = max($item->dailyProgress
                ->whereBetween('progress_date', [$fromDate, $toDate])
                ->sum('quantity'), 0);

            // Progress before from_date
            $item->previous_progress = max($item->dailyProgress
                ->where('progress_date', '<', $fromDate)
                ->sum('quantity'), 0);

            // Total progress until to_date
            $item->total_completed = max($item->dailyProgress
                ->where('progress_date', '<=', $toDate)
                ->sum('quantity'), 0);

            // Calculate planned values
            $startDate = $project->start_date ? Carbon::parse($project->start_date) : now();
            $endDate = $project->end_date ? Carbon::parse($project->end_date) : now()->addYear();

            $totalDays = $startDate->diffInDays($endDate);
            $daysUntilFromDate = $startDate->diffInDays(Carbon::parse($fromDate));
            $daysInPeriod = Carbon::parse($fromDate)->diffInDays(Carbon::parse($toDate)) + 1;
            $daysUntilToDate = $daysUntilFromDate + $daysInPeriod;

            $item->planned_previous = $totalDays > 0 ? ($daysUntilFromDate / $totalDays) * $item->total_quantity : 0;
            $item->planned_period = $totalDays > 0 ? ($daysInPeriod / $totalDays) * $item->total_quantity : 0;
            $item->planned_total = $totalDays > 0 ? ($daysUntilToDate / $totalDays) * $item->total_quantity : 0;

            // Percentages
            $item->planned_previous_percent = $item->total_quantity > 0
                ? round(($item->planned_previous / $item->total_quantity) * 100, 2)
                : 0;

            $item->previous_progress_percent = $item->total_quantity > 0
                ? round(($item->previous_progress / $item->total_quantity) * 100, 2)
                : 0;

            $item->planned_period_percent = $item->total_quantity > 0
                ? round(($item->planned_period / $item->total_quantity) * 100, 2)
                : 0;

            $item->period_progress_percent = $item->total_quantity > 0
                ? round(($item->period_progress / $item->total_quantity) * 100, 2)
                : 0;

            $item->planned_total_percent = $item->total_quantity > 0
                ? round(($item->planned_total / $item->total_quantity) * 100, 2)
                : 0;

            $item->total_completed_percent = $item->total_quantity > 0
                ? round(($item->total_completed / $item->total_quantity) * 100, 2)
                : 0;

            $item->remaining = max($item->total_quantity - $item->total_completed, 0);
            $item->remaining_percent = $item->total_quantity > 0
                ? round(($item->remaining / $item->total_quantity) * 100, 2)
                : 0;
        });

        // Prepare data for export
        $exportData = [];

        // Add main headers
        $exportData[] = ['Project Progress Report'];
        $exportData[] = ['Project: ' . $project->name];
        $exportData[] = ['Period: From ' . Carbon::parse($fromDate)->format('d/m/Y') . ' To ' . Carbon::parse($toDate)->format('d/m/Y')];
        $exportData[] = ['Export Date: ' . Carbon::now()->format('d/m/Y')];
        $exportData[] = []; // Empty row

        // Add column headers (two rows like in the HTML table)
        $exportData[] = [
            'SL', 'Activity Description', 'Total Quantity', 'Unit',
            'Planned Qty', 'Planned %', 'Actual Qty', 'Actual %', // Previous
            'Planned Qty', 'Planned %', 'Actual Qty', 'Actual %', // Current
            'Planned Qty', 'Planned %', 'Actual Qty', 'Actual %', // Completed
            'Qty Remaining', '% Remaining', 'Target Completion Date'
        ];

        $exportData[] = [
            '', '', '', '',
            'Previous', 'Previous', 'Previous', 'Previous', // Previous section
            'Current', 'Current', 'Current', 'Current', // Current section
            'Completed', 'Completed', 'Completed', 'Completed', // Completed section
            '', '', '' // Remaining and target date
        ];

        // Add data rows
        foreach ($project->items as $index => $item) {
            $exportData[] = [
                $index + 1,
                $item->workItem->name,
                $item->total_quantity,
                strtoupper($item->workItem->unit),
                $item->planned_previous,
                $item->planned_previous_percent . '%',
                $item->previous_progress,
                $item->previous_progress_percent . '%',
                $item->planned_period,
                $item->planned_period_percent . '%',
                $item->period_progress,
                $item->period_progress_percent . '%',
                $item->planned_total,
                $item->planned_total_percent . '%',
                $item->total_completed,
                $item->total_completed_percent . '%',
                $item->remaining,
                $item->remaining_percent . '%',
                $item->end_date ? Carbon::parse($item->end_date)->format('d/m/Y') : 'N/A'
            ];
        }

        // File name
        $fileName = 'Progress_Report_' . $project->name . '_' . now()->format('Y_m_d_His') . '.xlsx';

        // Export using FastExcel
        return (new FastExcel(collect($exportData)))->download($fileName);

    } catch (\Exception $e) {
        return back()->with('error', 'Error exporting project report: ' . $e->getMessage());
    }
}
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
        'items.*.end_date' => 'required|date|after_or_equal:start_date', // تأكد من وجود end_date للبند
        'project_type_id' => 'required|exists:project_types,id',
        'working_days' => 'required|integer|min:1|max:7',
        'daily_work_hours' => 'required|integer|min:1|max:24',
        'holidays' => 'nullable|integer|min:0',
        'employees' => 'required|array',
        'employees.*' => 'exists:employees,id',
    ]);

    // إنشاء المشروع بدون end_date مؤقتًا
    $project = Project::create([
        'name' => $validated['name'],
        'description' => $validated['description'] ?? null,
        'client_id' => $validated['client_id'],
        'start_date' => $validated['start_date'],
        'end_date' => null, // سيتم تحديثه لاحقًا
        'status' => $validated['status'],
        'working_zone' => $validated['working_zone'],
        'project_type_id' => $validated['project_type_id'],
        'working_days' => $validated['working_days'],
        'daily_work_hours' => $validated['daily_work_hours'],
        'holidays' => $validated['holidays'] ?? 0,
    ]);

    $latestEndDate = null;

    // إضافة بنود المشروع
    foreach ($validated['items'] as $item) {
        // التأكد من وجود end_date للبند
        if (empty($item['end_date'])) {
            // إذا لم يتم تقديم end_date، استخدم تاريخًا افتراضيًا (مثل start_date + 30 يوم)
            $itemEndDate = Carbon::parse($validated['start_date'])->addDays(30);
        } else {
            $itemEndDate = Carbon::parse($item['end_date']);
        }

        $projectItem = $project->items()->create([
            'project_id' => $project->id,
            'work_item_id' => $item['work_item_id'],
            'total_quantity' => $item['total_quantity'],
            'estimated_daily_qty' => $item['estimated_daily_qty'],
            'completed_quantity' => 0,
            'remaining_quantity' => $item['total_quantity'],
            'start_date' => $validated['start_date'],
            'end_date' => $itemEndDate, // استخدام end_date المحدد
            'planned_end_date' => $itemEndDate,
        ]);

        // تحديث latestEndDate ليكون آخر end_date بين البنود
        if (is_null($latestEndDate) || $itemEndDate->gt($latestEndDate)) {
            $latestEndDate = $itemEndDate;
        }
    }

    // تحديث المشروع بالـ end_date النهائي (آخر بند)
    if ($latestEndDate) {
        $project->update(['end_date' => $latestEndDate]);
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
                    'estimated_daily_qty' => $item->estimated_daily_qty, // ✅ ضيفي دي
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
        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'working_zone' => 'required|string|max:255',
        'project_type' => 'nullable|string|max:255',
        'items' => 'required|array|min:1',
        'items.*.work_item_id' => 'required|exists:work_items,id',
        'items.*.total_quantity' => 'required|numeric|min:0.01',
        'items.*.estimated_daily_qty' => 'required|numeric|min:0.01',
        'items.*.end_date' => 'required|date|after_or_equal:start_date', // تأكد من وجود end_date للبند
        'project_type_id' => 'required|exists:project_types,id',
    ]);

    // تحديث بيانات المشروع
    $project->update([
        'name' => $validated['name'],
        'description' => $validated['description'],
        'client_id' => $validated['client_id'],
        'status' => $validated['status'],
        'start_date' => $validated['start_date'],
        'working_zone' => $validated['working_zone'],
        'project_type_id' => $validated['project_type_id'],
    ]);

    // تحديث الموظفين
    if ($request->has('employees')) {
        $project->employees()->sync($request->employees);
    }

    $existingItems = $project->items->keyBy('work_item_id');
    $latestEndDate = null;

    foreach ($request->items as $item) {
        // التأكد من وجود end_date للبند
        if (empty($item['end_date'])) {
            // إذا لم يتم تقديم end_date، استخدم تاريخًا افتراضيًا
            $itemEndDate = Carbon::parse($validated['start_date'])->addDays(30);
        } else {
            $itemEndDate = Carbon::parse($item['end_date']);
        }

        if ($existingItems->has($item['work_item_id'])) {
            $existingItem = $existingItems[$item['work_item_id']];
            $existingItem->update([
                'total_quantity' => $item['total_quantity'],
                'estimated_daily_qty' => $item['estimated_daily_qty'],
                'end_date' => $itemEndDate,
            ]);

            // تحديث latestEndDate
            if (is_null($latestEndDate) || $itemEndDate->gt($latestEndDate)) {
                $latestEndDate = $itemEndDate;
            }
        } else {
            $newItem = ProjectItem::create([
                'project_id' => $project->id,
                'work_item_id' => $item['work_item_id'],
                'total_quantity' => $item['total_quantity'],
                'estimated_daily_qty' => $item['estimated_daily_qty'],
                'completed_quantity' => 0,
                'remaining_quantity' => $item['total_quantity'],
                'start_date' => $validated['start_date'],
                'end_date' => $itemEndDate,
                'planned_end_date' => $itemEndDate,
            ]);

            // تحديث latestEndDate
            if (is_null($latestEndDate) || $itemEndDate->gt($latestEndDate)) {
                $latestEndDate = $itemEndDate;
            }
        }
    }

    // تحديث الـ end_date للمشروع بناءً على آخر بند
    $project->update(['end_date' => $latestEndDate]);

    // حذف البنود التي تم إزالتها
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



public function progress(Project $project, Request $request)
{
    // التحقق من الصلاحيات أولاً
    // $this->authorize('view', $project);

    // استخدام تاريخ اليوم كقيمة افتراضية لـ to_date
    $toDate = $request->input('to_date', Carbon::today()->format('Y-m-d'));

    // استخدام أسبوع قبل to_date كقيمة افتراضية لـ from_date
    $fromDate = $request->input('from_date', Carbon::parse($toDate)->subWeek()->format('Y-m-d'));

    // تحميل المشروع مع العناصر المرتبطة فقط
    $project->load(['client', 'items.workItem']);

    // تحميل التقدم اليومي مع فلترة حسب التاريخ
    $project->items->each(function ($item) use ($fromDate, $toDate) {
        // التقدم خلال الفترة المحددة (من from_date إلى to_date)
        $item->period_progress = max($item->dailyProgress()
            ->whereBetween('progress_date', [$fromDate, $toDate])
            ->sum('quantity'), 0); // منع القيم السالبة

        // التقدم قبل from_date (التراكمي حتى from_date)
        $item->previous_progress = max($item->dailyProgress()
            ->where('progress_date', '<', $fromDate)
            ->sum('quantity'), 0); // منع القيم السالبة

        // التقدم الكلي حتى to_date
        $item->total_completed = max($item->dailyProgress()
            ->where('progress_date', '<=', $toDate)
            ->sum('quantity'), 0); // منع القيم السالبة

        // التأكد من أن total_completed = previous_progress + period_progress
        // (قد يكون هناك اختلاف بسيط بسبب التواريخ)
        if ($item->total_completed != ($item->previous_progress + $item->period_progress)) {
            $item->total_completed = $item->previous_progress + $item->period_progress;
        }

        // نسبة الإنجاز
        $item->progress_percentage = $item->total_quantity > 0
            ? min(round(($item->total_completed / $item->total_quantity) * 100, 2), 100) // عدم تجاوز 100%
            : 0;
    });

    // حساب التقدم العام للمشروع
    $totalProjectQuantity = $project->items->sum('total_quantity');
    $totalCompletedQuantity = $project->items->sum('total_completed');
    $projectProgress = $totalProjectQuantity > 0
        ? min(round(($totalCompletedQuantity / $totalProjectQuantity) * 100, 2), 100) // عدم تجاوز 100%
        : 0;

    return view('projects.progress', compact('project', 'projectProgress', 'fromDate', 'toDate'));
}
}
