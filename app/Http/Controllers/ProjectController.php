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
use App\Models\DailyProgress;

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
            Auth::user()->can('projects-view-all')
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
                $projects = Project::whereHas('employees', function ($query) use ($employee) {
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

    /**
     * صفحة إنشاء مشروع
     */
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

    /**
     * تخزين مشروع جديد
     */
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
            'items.*.end_date' => 'required|date|after_or_equal:start_date',
            'project_type_id' => 'required|exists:project_types,id',
            'working_days' => 'required|integer|min:1|max:7',
            'daily_work_hours' => 'required|integer|min:1|max:24',
            'holidays' => 'nullable|integer|min:0',
            'employees' => 'required|array',
            'employees.*' => 'exists:employees,id',
        ]);

        // إنشاء المشروع
        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'client_id' => $validated['client_id'],
            'start_date' => $validated['start_date'],
            'end_date' => null,
            'status' => $validated['status'],
            'working_zone' => $validated['working_zone'],
            'project_type_id' => $validated['project_type_id'],
            'working_days' => $validated['working_days'],
            'daily_work_hours' => $validated['daily_work_hours'],
            'holidays' => $validated['holidays'] ?? 0,
        ]);

        $latestEndDate = null;

        // إضافة البنود
        foreach ($validated['items'] as $item) {
            $itemEndDate = !empty($item['end_date'])
                ? Carbon::parse($item['end_date'])
                : Carbon::parse($validated['start_date'])->addDays(30);

          $project->items()->create([
    'work_item_id' => $item['work_item_id'],
    'total_quantity' => $item['total_quantity'],
    'estimated_daily_qty' => $item['estimated_daily_qty'],
    'completed_quantity' => 0,
    'remaining_quantity' => $item['total_quantity'],
    'start_date' => $item['start_date'] ?? $validated['start_date'], // ✅ خليه يجي من البند نفسه
    'end_date' => $itemEndDate,
    'planned_end_date' => $itemEndDate,
]);


            if (is_null($latestEndDate) || $itemEndDate->gt($latestEndDate)) {
                $latestEndDate = $itemEndDate;
            }
        }

        // تحديث تاريخ نهاية المشروع
        if ($latestEndDate) {
            $project->update(['end_date' => $latestEndDate]);
        }

        // ربط الموظفين
        $project->employees()->sync($validated['employees']);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', 'تم إضافة المشروع بنجاح');
    }

    /**
     * عرض تفاصيل المشروع
     */
    public function show(Project $project)
    {
        if (
            !(Auth::user()->hasRole('admin') ||
              Auth::user()->hasRole('manager') ||
              Auth::user()->can('projects-view-all'))
        ) {
            $employee = Auth::user()->employee;

            if (!$employee || !$project->employees->contains($employee->id)) {
                abort(403, 'غير مصرح لك بالوصول إلى هذا المشروع');
            }
        }

        $project->load([
            'client',
            'items.workItem',
            'items' => fn($q) => $q->withSum('dailyProgress', 'quantity'),
            'items.dailyProgress' => fn($q) => $q->orderBy('progress_date', 'desc')->limit(5)->with('employee'),
            'dailyProgress.employee'
        ]);

        $totalQuantity = $project->items->sum('total_quantity');
        $totalCompleted = $project->items->sum('daily_progress_sum_quantity');

        $overallProgress = $totalQuantity > 0
            ? ($totalCompleted / $totalQuantity) * 100
            : 0;

        $employees = Employee::all();
        if ($employees->isEmpty()) {
            $employees = collect([new Employee(['name' => 'لا يوجد موظفين'])]);
        }

        return view('projects.show', compact('project', 'employees', 'overallProgress'));
    }

    /**
     * صفحة تعديل المشروع
     */
    public function edit(Project $project)
    {
        $initialItems = $project->items->map(function ($item) {
            return [
                'work_item_id' => $item->work_item_id,
                'total_quantity' => $item->total_quantity,
                'name' => $item->workItem->name,
                'unit' => $item->workItem->unit,
                'estimated_daily_qty' => $item->estimated_daily_qty,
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

    /**
     * تحديث بيانات المشروع
     */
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
        'items.*.start_date' => 'required|date|after_or_equal:start_date', // ✅ إضافة
        'items.*.end_date' => 'required|date|after_or_equal:items.*.start_date',
        'project_type_id' => 'required|exists:project_types,id',
    ]);

    $project->update([
        'name' => $validated['name'],
        'description' => $validated['description'],
        'client_id' => $validated['client_id'],
        'status' => $validated['status'],
        'start_date' => $validated['start_date'],
        'working_zone' => $validated['working_zone'],
        'project_type_id' => $validated['project_type_id'],
    ]);

    if ($request->has('employees')) {
        $project->employees()->sync($request->employees);
    }

    $existingItems = $project->items->keyBy('work_item_id');
    $latestEndDate = null;

    foreach ($request->items as $item) {
        $itemEndDate = !empty($item['end_date'])
            ? Carbon::parse($item['end_date'])
            : Carbon::parse($validated['start_date'])->addDays(30);

        if ($existingItems->has($item['work_item_id'])) {
            $existingItems[$item['work_item_id']]->update([
                'total_quantity' => $item['total_quantity'],
                'estimated_daily_qty' => $item['estimated_daily_qty'],
                'start_date' => $item['start_date'] ?? $validated['start_date'], // ✅
                'end_date' => $itemEndDate,
            ]);
        } else {
            ProjectItem::create([
                'project_id' => $project->id,
                'work_item_id' => $item['work_item_id'],
                'total_quantity' => $item['total_quantity'],
                'estimated_daily_qty' => $item['estimated_daily_qty'],
                'completed_quantity' => 0,
                'remaining_quantity' => $item['total_quantity'],
                'start_date' => $item['start_date'] ?? $validated['start_date'], // ✅
                'end_date' => $itemEndDate,
                'planned_end_date' => $itemEndDate,
            ]);
        }

        if (is_null($latestEndDate) || $itemEndDate->gt($latestEndDate)) {
            $latestEndDate = $itemEndDate;
        }
    }

    $project->update(['end_date' => $latestEndDate]);

    $project->items()
        ->whereNotIn('work_item_id', collect($request->items)->pluck('work_item_id'))
        ->delete();

    return redirect()
        ->route('projects.show', $project->id)
        ->with('success', 'تم تحديث المشروع بنجاح');
}


    /**
     * حذف مشروع
     */
    public function destroy(Project $project)
    {
        DB::beginTransaction();

        try {
            $project->items()->each(function ($item) {
                if (method_exists($item, 'dailyProgress')) {
                    $item->dailyProgress()->delete();
                }
                $item->delete();
            });

            $project->delete();

            DB::commit();

            return redirect()
                ->route('projects.index')
                ->with('success', 'تم حذف المشروع وكل البيانات المرتبطة به بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'حدث خطأ أثناء الحذف: ' . $e->getMessage());
        }
    }


public function ganttChart(Project $project)
{

    $projectItems = $project->projectItems()
        ->with(['workItem'])
        ->orderBy('start_date')
        ->get();

    return view('projects.gantt', compact('project', 'projectItems'));
}


// غير إلى:
public function ganttData(Project $project)
{
    $projectItems = $project->projectItems()
        ->with(['workItem', 'dailyProgresses'])
        ->orderBy('start_date')
        ->get();

    $ganttData = [];

    foreach ($projectItems as $item) {
        // حساب التقدم الفعلي
        $totalCompleted = $item->dailyProgresses->sum('quantity');
        $progressPercentage = $item->total_quantity > 0
            ? min(100, ($totalCompleted / $item->total_quantity) * 100)
            : 0;

        // تحديد حالة المهمة
        $status = 'pending';
        if ($progressPercentage >= 100) {
            $status = 'completed';
        } elseif ($progressPercentage > 0) {
            $status = 'active';
        }

        $ganttData[] = [
            'id' => $item->id,
            'name' => $item->workItem->name,
            'unit' => $item->workItem->unit,
            'start_date' => $item->start_date,
            'end_date' => $item->end_date,
            'total_quantity' => $item->total_quantity,
            'completed_quantity' => $totalCompleted,
            'progress' => round($progressPercentage, 1),
            'status' => $status,
            'shift' => $item->shift,
            'estimated_daily_qty' => $item->estimated_daily_qty
        ];
    }

    return response()->json([
        'project' => [
            'id' => $project->id,
            'name' => $project->name,
            'start_date' => $project->start_date,
            'status' => $project->status,
            'client' => $project->client->name
        ],
        'tasks' => $ganttData
    ]);
}
    /**
     * عرض تقدم المشروع
     */
    public function progress(Project $project, Request $request)
    {
        $toDate = $request->input('to_date', Carbon::today()->format('Y-m-d'));
        $fromDate = $request->input('from_date', Carbon::parse($toDate)->subWeek()->format('Y-m-d'));

        $project->load(['client', 'items.workItem']);

        $project->items->each(function ($item) use ($fromDate, $toDate) {
            $item->period_progress = max($item->dailyProgress()->whereBetween('progress_date', [$fromDate, $toDate])->sum('quantity'), 0);
            $item->previous_progress = max($item->dailyProgress()->where('progress_date', '<', $fromDate)->sum('quantity'), 0);
            $item->total_completed = max($item->dailyProgress()->where('progress_date', '<=', $toDate)->sum('quantity'), 0);

            if ($item->total_completed != ($item->previous_progress + $item->period_progress)) {
                $item->total_completed = $item->previous_progress + $item->period_progress;
            }

            $item->progress_percentage = $item->total_quantity > 0
                ? min(round(($item->total_completed / $item->total_quantity) * 100, 2), 100)
                : 0;
        });

        $totalProjectQuantity = $project->items->sum('total_quantity');
        $totalCompletedQuantity = $project->items->sum('total_completed');
        $projectProgress = $totalProjectQuantity > 0
            ? min(round(($totalCompletedQuantity / $totalProjectQuantity) * 100, 2), 100)
            : 0;

        return view('projects.progress', compact('project', 'projectProgress', 'fromDate', 'toDate'));
    }
public function dashboard(Project $project, Request $request)
{
    // تحميل العلاقات المطلوبة مع البيانات الإضافية
    $project->load([
        'client',
        'items.workItem',
        'items.dailyProgress' => function($query) {
            $query->orderBy('progress_date', 'desc');
        },
        'employees.dailyProgress', // تحميل تقدم الموظفين
        'dailyProgress.employee'
    ]);

    // حساب الإحصائيات الأساسية
    $totalItems = $project->items->count();
    $totalEmployees = $project->employees->count();

    // حساب التقدم العام
    $totalQuantity = $project->items->sum('total_quantity');
    $totalCompleted = $project->items->sum('completed_quantity');
    $overallProgress = $totalQuantity > 0 ? ($totalCompleted / $totalQuantity) * 100 : 0;

    // حساب الأيام
    $daysPassed = 0;
    $daysRemaining = 0;

    if ($project->start_date && $project->end_date) {
        $startDate = Carbon::parse($project->start_date);
        $endDate = Carbon::parse($project->end_date);
        $today = Carbon::today();

        $daysPassed = $today->diffInDays($startDate);
        $daysRemaining = $today->diffInDays($endDate);

        // إذا انتهى المشروع
        if ($today->gt($endDate)) {
            $daysRemaining = 0;
        }
    }

    // تحضير بيانات الرسوم البيانية
    $chartData = $this->prepareChartData($project);

    // التقدم اليومي (آخر 7 أيام)
    $recentProgress = $this->getRecentProgress($project);

    // حالة المشروع
    $projectStatus = $this->getProjectStatus($project, $overallProgress, $daysRemaining);

    return view('projects.dashboard', compact(
        'project',
        'totalItems',
        'totalEmployees',
        'overallProgress',
        'daysPassed',
        'daysRemaining',
        'chartData',
        'recentProgress',
        'projectStatus'
    ));
}

    /**
     * تحضير بيانات الرسوم البيانية
     */
    private function prepareChartData(Project $project)
    {
        $workItems = $project->items->map(function($item) {
            return $item->workItem->name;
        });

        $completionPercentages = $project->items->map(function($item) {
            return $item->total_quantity > 0
                ? ($item->completed_quantity / $item->total_quantity) * 100
                : 0;
        });

        // بيانات التقدم اليومي للأسبوع الحالي
        $weeklyProgress = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyTotal = DailyProgress::whereHas('projectItem', function($query) use ($project) {
                    $query->where('project_id', $project->id);
                })
                ->whereDate('progress_date', $date)
                ->sum('quantity');

            $weeklyProgress[] = [
                'date' => $date->format('Y-m-d'),
                'progress' => $dailyTotal
            ];
        }

        return [
            'work_items' => $workItems,
            'completion_percentages' => $completionPercentages,
            'weekly_progress' => $weeklyProgress
        ];
    }

    /**
     * الحصول على التقدم الحديث
     */
    private function getRecentProgress(Project $project)
    {
        return DailyProgress::whereHas('projectItem', function($query) use ($project) {
                $query->where('project_id', $project->id);
            })
            ->with(['employee', 'projectItem.workItem'])
            ->orderBy('progress_date', 'desc')
            ->take(10)
            ->get()
            ->groupBy('progress_date')
            ->take(5);
    }

    /**
     * تحديد حالة المشروع
     */
    private function getProjectStatus(Project $project, $progress, $daysRemaining)
    {
        if ($project->status == 'completed') {
            return [
                'status' => 'completed',
                'message' => __('general.completed'),
                'color' => 'success',
                'icon' => 'check-circle'
            ];
        }

        if ($project->status == 'pending') {
            return [
                'status' => 'pending',
                'message' => __('general.pending'),
                'color' => 'warning',
                'icon' => 'clock'
            ];
        }

        // حساب المعدل المطلوب للانتهاء في الوقت المحدد
        $requiredDailyProgress = 0;
        if ($daysRemaining > 0) {
            $remainingWork = 100 - $progress;
            $requiredDailyProgress = $remainingWork / $daysRemaining;
        }

        $currentDailyProgress = $this->getAverageDailyProgress($project);

        if ($currentDailyProgress >= $requiredDailyProgress) {
            return [
                'status' => 'ahead_of_schedule',
                'message' => __('general.ahead_of_schedule'),
                'color' => 'success',
                'icon' => 'rocket'
            ];
        } else {
            return [
                'status' => 'behind_schedule',
                'message' => __('general.behind_schedule'),
                'color' => 'danger',
                'icon' => 'exclamation-triangle'
            ];
        }
    }

    /**
     * حساب متوسط التقدم اليومي
     */
    private function getAverageDailyProgress(Project $project)
    {
        $totalDays = Carbon::parse($project->start_date)->diffInDays(Carbon::today());
        if ($totalDays == 0) return 0;

        return $project->items->sum('completed_quantity') / $totalDays;
    }

}
