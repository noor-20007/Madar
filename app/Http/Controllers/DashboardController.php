<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkItem;
use App\Models\DailyProgress;
use App\Models\ProjectItem;
use App\Models\Employee;
use App\Models\ProjectType;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

use Illuminate\Database\Eloquent\Builder;

class DashboardController extends Controller
{
public function index(Request $request)
{
    // قاعدة الاستعلام الأساسية
    $query = Project::query();

    // فلترة حسب الحالة
    if ($request->status && $request->status != 'all') {
        $query->where('status', $request->status);
    }

    // فلترة حسب الموظف
  // فلترة حسب الموظف
if ($request->employee_id) {
    $query->whereHas('employees', function($q) use ($request) {
        $q->where('employees.id', $request->employee_id);
    });
}

    // فلترة حسب نوع المشروع
    if ($request->type_id) {
        $query->where('project_type_id', $request->type_id);
    }

    // فلترة حسب المشروع
    if ($request->project_id) {
        $query->where('id', $request->project_id);
    }

    // فلترة حسب البند
    if ($request->item_id) {
        $query->whereHas('items', function($q) use ($request) {
            $q->where('work_item_id', $request->item_id);
        });
    }

    // فلترة حسب النطاق الزمني
    if ($request->date_range) {
        $query->where('created_at', '>=', now()->subDays($request->date_range));
    }

    // جلب المشاريع مع حساب التقدم
    $projects = $query->with(['items', 'dailyProgress'])->get()->map(function ($project) {
        $totalQuantity = $project->items->sum('total_quantity');
        $completedQuantity = $project->dailyProgress->sum('quantity');

        $project->progress = $totalQuantity > 0
            ? round(($completedQuantity / $totalQuantity) * 100)
            : 0;

        $project->total_quantity = $totalQuantity;
        return $project;
    });

    // الحسابات العامة
    $progress = $this->calculateOverallProgress();
    $itemsCount = WorkItem::count();
    $dailyFormsCount = DailyProgress::distinct('progress_date')->count();
    $projectsCount = Project::count();
    $teamMembersCount = Employee::count();

    // بيانات المخططات
    $projectProgressData = $this->getProjectProgressData($query);
    $projectStatusData = $this->getProjectStatusData($query);
$plannedVsActualData = $this->getPlannedVsActualData($query); // Add this line
    // باقي البيانات للفلترة
    $teamMembers = Employee::all();
    $projectTypes = ProjectType::all();
    $allProjects = Project::all();
    $allItems = WorkItem::all();

    // إذا كان الطلب AJAX، إرجاع بيانات JSON
    if ($request->ajax()) {
        return response()->json([
            'itemsCount' => $itemsCount,
            'dailyFormsCount' => $dailyFormsCount,
            'projectsCount' => $projectsCount,
            'progress' => $progress,
            'projectProgressData' => $projectProgressData,
                  'plannedVsActualData' => $plannedVsActualData, // Add this line
            'projectStatusData' => $projectStatusData,
            'projects' => $projects
        ]);
    }

    return view('dashboard', compact(
        'progress',
        'itemsCount',
        'dailyFormsCount',
        'projectsCount',
        'projectProgressData',
        'projectStatusData',
        'projects',
        'teamMembers',
        'projectTypes',
        'allProjects',
        'allItems',
        'request',
         'plannedVsActualData', // Add this line
        'teamMembersCount'
    ));
}
private function getPlannedVsActualData($query = null)
{
    $projects = $query ? $query->with(['items', 'dailyProgress'])->get() : Project::with(['items', 'dailyProgress'])->get();

    $labels = [];
    $planned = [];
    $actual = [];

    foreach ($projects as $project) {
        // Calculate actual progress
        $totalQuantity = $project->items->sum('total_quantity');
        $completedQuantity = $project->dailyProgress->sum('quantity');
        $actualProgress = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;

        // Calculate planned progress based on timeline
        $plannedProgress = 0;
        if ($project->start_date && $project->end_date) {
            $startDate = Carbon::parse($project->start_date);
            $endDate = Carbon::parse($project->end_date);
            $today = Carbon::today();

            if ($today->greaterThanOrEqualTo($endDate)) {
                $plannedProgress = 100;
            } elseif ($today->greaterThanOrEqualTo($startDate)) {
                $totalDays = $startDate->diffInDays($endDate);
                $daysPassed = $startDate->diffInDays($today);
                $plannedProgress = min(100, round(($daysPassed / $totalDays) * 100));
            }
        }

        $labels[] = $project->name;
        $planned[] = $plannedProgress;
        $actual[] = $actualProgress;
    }

    return [
        'labels' => $labels,
        'planned' => $planned,
        'actual' => $actual
    ];
}
private function getProjectProgressData($query = null)
{
    $projects = $query ? $query->with(['items', 'dailyProgress'])->get() : Project::with(['items', 'dailyProgress'])->get();

    $labels = [];
    $data = [];

    foreach ($projects as $project) {
        $totalQuantity = $project->items->sum('total_quantity');
        $completedQuantity = $project->dailyProgress->sum('quantity');

        $labels[] = $project->name;
        $data[] = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
    }

    return [
        'labels' => $labels,
        'data' => $data
    ];
}

private function getProjectStatusData($query = null)
{
    if ($query) {
        $active = (clone $query)->where('status', 'active')->count();
        $completed = (clone $query)->where('status', 'completed')->count();
        $pending = (clone $query)->where('status', 'pending')->count();
    } else {
        $active = Project::where('status', 'active')->count();
        $completed = Project::where('status', 'completed')->count();
        $pending = Project::where('status', 'pending')->count();
    }

    return [$active, $completed, $pending];
}
    private function calculateOverallProgress()
    {
        $totalQuantity = ProjectItem::sum('total_quantity');
        $completedQuantity = DailyProgress::sum('quantity');

        return $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
    }
    // private function getProjectProgressData()
    // {
    //     $projects = Project::with(['items', 'dailyProgress'])->get();

    //     $labels = [];
    //     $data = [];

    //     foreach ($projects as $project) {
    //         $totalQuantity = $project->items->sum('total_quantity');
    //         $completedQuantity = $project->dailyProgress->sum('quantity');

    //         $labels[] = $project->name;
    //         $data[] = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
    //     }

    //     return [
    //         'labels' => $labels,
    //         'data' => $data
    //     ];
    // }

    // private function getProjectStatusData()
    // {
    //     return [
    //         Project::where('status', 'active')->count(),
    //         Project::where('status', 'completed')->count(),
    //         Project::where('status', 'pending')->count()
    //     ];
    // }
}
