<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use App\Models\Client;
use App\Models\WorkItem;
use App\Models\ProjectItem;
use App\Models\Employee;
use App\Models\ProjectTemplate;
use Illuminate\Http\Request;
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
    $this->middleware('can:projects-progress')->only('progress');
}
    public function index()
    {
        $projects = Project::with('client')
            ->withCount('items')
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {

        $clients = Client::all();
        $workItems = WorkItem::all();
        $employees = Employee::all();
        $templates = ProjectTemplate::all();
        $templates = ProjectTemplate::with(['items.workItem'])->get();

// خفّفي البيانات قبل ما تبعتيها للـ view
$templates = ProjectTemplate::with(['items.workItem'])->get();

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
        })->values(), // ← مهم عشان يرجع Array مرتّب مش collection
    ];
});


        return view('projects.create', compact('clients', 'workItems', 'employees', 'templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'working_zone' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.work_item_id' => 'required|exists:work_items,id',
            'items.*.total_quantity' => 'required|numeric|min:0.01',
        ]);

        // إنشاء المشروع
        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'client_id' => $validated['client_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => 'active',
            'working_zone' => $validated['working_zone'],
        ]);

        // إضافة بنود المشروع
        foreach ($request->items as $item) {
            $startDate = $validated['start_date'];
            $endDate = $validated['end_date'];
            $days = $startDate && $endDate ? Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1 : 1;
            $dailyQuantity = $item['total_quantity'] / max($days, 1);

            ProjectItem::create([
                'project_id' => $project->id,
                'work_item_id' => $item['work_item_id'],
                'total_quantity' => $item['total_quantity'],
                'completed_quantity' => 0,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'daily_quantity' => round($dailyQuantity, 2),
                'completion_percentage' => 0
            ]);
        }

        // ربط الموظفين بالمشروع
        if ($request->has('employees')) {
            $project->employees()->sync($request->employees);
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', 'تم إضافة المشروع بنجاح');
    }

public function show(Project $project)
{
    // Load relations
    $project->load([
        'client' => function($query) {
            $query->withDefault([
                'name' => 'عميل غير معروف'
            ]);
        },
        'items.workItem' => function($query) {
            $query->withDefault([
                'name' => 'عنصر عمل غير معروف'
            ]);
        },
        'items' => function ($query) {
            $query->withSum('dailyProgress', 'quantity');
        },
        'items.dailyProgress' => function($query) {
            $query->orderBy('progress_date', 'desc')
                  ->limit(5)
                  ->with(['employee' => function($q) {
                      $q->withDefault([
                          'name' => 'موظف غير معروف'
                      ]);
                  }]);
        },
        'dailyProgress.employee' => function($query) {
            $query->withDefault([
                'name' => 'موظف غير معروف'
            ]);
        }
    ]);

    // Calculate progress for each item and overall progress
    $totalQuantity = 0;
    $totalCompleted = 0;

    foreach ($project->items as $item) {
        $item->completed_quantity = $item->daily_progress_sum_quantity ?? 0;
        $item->remaining_quantity = $item->total_quantity - $item->completed_quantity;
        $item->completion_percentage = $item->total_quantity > 0
            ? ($item->completed_quantity / $item->total_quantity) * 100
            : 0;

        $totalQuantity += $item->total_quantity;
        $totalCompleted += $item->completed_quantity;
    }

    $overallProgress = $totalQuantity > 0 ? ($totalCompleted / $totalQuantity) * 100 : 0;

    // Get employees
    $employees = Employee::all();

    if ($employees->isEmpty()) {
        $employees = collect([new Employee(['name' => 'لا يوجد موظفين'])]);
    }

    return view('projects.show', compact('project', 'employees', 'overallProgress'));
}

    public function edit(Project $project)
    {
        $project->load('items.workItem', 'employees');
        $clients = Client::all();
        $workItems = WorkItem::all();
        $employees = Employee::all();
        $templates = ProjectTemplate::all();


        return view('projects.edit', compact('project', 'clients', 'workItems', 'employees', 'templates'));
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
        'items' => 'required|array|min:1',
        'items.*.work_item_id' => 'required|exists:work_items,id',
        'items.*.total_quantity' => 'required|numeric|min:0.01',
    ]);

    // تحديث المشروع
    $project->update([
        'name' => $validated['name'],
        'description' => $validated['description'],
        'client_id' => $validated['client_id'],
        'status' => $validated['status'],
        'start_date' => $validated['start_date'],
        'end_date' => $validated['end_date'],
        'working_zone' => $validated['working_zone'],
    ]);
    // تحديث الموظفين المرتبطين بالمشروع
    if ($request->has('employees')) {
        $project->employees()->sync($request->employees);
    }

    // حذف البنود القديمة (لو حابة تحدثيهم بدل الحذف ممكن نعمل تعديل بدلًا من حذف)
    $project->items()->delete();

    // إضافة البنود الجديدة
    foreach ($request->items as $item) {
        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];
        $days = $startDate && $endDate ? Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1 : 1;
        $dailyQuantity = $item['total_quantity'] / max($days, 1);

        ProjectItem::create([
            'project_id' => $project->id,
            'work_item_id' => $item['work_item_id'],
            'total_quantity' => $item['total_quantity'],
            'completed_quantity' => 0,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'daily_quantity' => round($dailyQuantity, 2),
            'completion_percentage' => 0
        ]);
    }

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

public function progress(Project $project)
{
    $project->load([
        'client',
        'items.workItem',
        'items.dailyProgress.employee'
    ]);

    // حساب التقدم لكل بند
    foreach ($project->items as $item) {
        $today = \Carbon\Carbon::today()->format('Y-m-d');
        $previousQuantity = $item->dailyProgress
            ->where('progress_date', '<', $today)
            ->sum('quantity');

        $todayQuantity = $item->dailyProgress
            ->where('progress_date', $today)
            ->sum('quantity');

        $totalCompleted = $previousQuantity + $todayQuantity;

        $item->completed_quantity = $totalCompleted;
        $item->progress_percentage = $item->total_quantity > 0
            ? round(($totalCompleted / $item->total_quantity) * 100, 2)
            : 0;
    }

    // حساب التقدم العام للمشروع
    $totalProjectQuantity = $project->items->sum('total_quantity');
    $totalCompletedQuantity = $project->items->sum('completed_quantity');
    $projectProgress = $totalProjectQuantity > 0
        ? round(($totalCompletedQuantity / $totalProjectQuantity) * 100, 2)
        : 0;

    return view('projects.progress', compact('project', 'projectProgress'));
}
}
