<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkItem;
use App\Models\DailyProgress;
use App\Models\ProjectItem;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

use Illuminate\Database\Eloquent\Builder;

class DashboardController extends Controller
{
    public function index()
    {
        $progress = $this->calculateOverallProgress();
        $itemsCount = WorkItem::count();
        $dailyFormsCount = DailyProgress::distinct('progress_date')->count();
        $projectsCount = Project::count();

        // بيانات المخططات
        $projectProgressData = $this->getProjectProgressData();
        $projectStatusData = $this->getProjectStatusData();

        // بيانات الجدول
        $projects = Project::withCount('items')
            ->withSum('dailyProgress', 'quantity')
            ->get()
            ->map(function($project) {
                $totalQuantity = $project->items->sum('total_quantity');
                $completedQuantity = $project->daily_progress_sum_quantity;

                $project->progress = $totalQuantity > 0
                    ? round(($completedQuantity / $totalQuantity) * 100)
                    : 0;

                $project->total_quantity = $totalQuantity;
                return $project;
            });

        // أعضاء الفريق للفلتر
        $teamMembers = Employee::all();

        return view('dashboard', compact(
            'progress',
            'itemsCount',
            'dailyFormsCount',
            'projectsCount',
            'projectProgressData',
            'projectStatusData',
            'projects',
            'teamMembers'
        ));
    }


    public function filter(Request $request)
    {
        Log::info('==== FILTER FUNCTION STARTED ====');

        try {
            // 1. فلترة حسب النطاق الزمني
            $dateRange = (int) $request->input('date_range', 30);
            $startDate = Carbon::now()->subDays($dateRange);

            Log::info("Date range: {$dateRange} days, Start date: {$startDate}");

            // 2. فلترة حسب الحالة
            $status = $request->input('status', 'all');
            Log::info("Status filter: {$status}");

            // 3. بناء الاستعلام الأساسي مع العلاقات
            $projectsQuery = Project::with(['items', 'dailyProgress' => function($query) use ($startDate) {
                $query->where('progress_date', '>=', $startDate);
            }]);

            // تطبيق فلترة الحالة
            if ($status !== 'all') {
                $projectsQuery->where('status', $status);
            }

            // 4. جلب المشاريع مع العلاقات
            $projects = $projectsQuery->get();
            Log::info("Found {$projects->count()} projects after status filter");

            // 5. تجهيز بيانات المشاريع
            $projectsWithData = [];

            foreach ($projects as $project) {
                try {
                    $totalQuantity = $project->items->sum('total_quantity');
                    $completedQuantity = $project->dailyProgress->sum('quantity');

                    // حساب التقدم
                    $progress = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;

                    $projectsWithData[] = [
                        'id' => $project->id,
                        'name' => $project->name,
                        'start_date' => $project->start_date,
                        'end_date' => $project->end_date,
                        'status' => $project->status,
                        'progress' => $progress,
                        'total_quantity' => $totalQuantity,
                        'completed_quantity' => $completedQuantity
                    ];

                } catch (\Exception $e) {
                    Log::warning("Error processing project {$project->id}: " . $e->getMessage());
                    continue;
                }
            }

            Log::info("Processed " . count($projectsWithData) . " projects successfully");

            // 6. حساب الإحصائيات العامة
            $itemsCount = WorkItem::count();

            $dailyFormsCount = DailyProgress::where('progress_date', '>=', $startDate)
                ->distinct('progress_date')
                ->count('progress_date');

            $projectsCount = count($projectsWithData);

            // 7. حساب التقدم العام
            $totalQuantity = ProjectItem::sum('total_quantity');
            $completedQuantity = DailyProgress::where('progress_date', '>=', $startDate)->sum('quantity');
            $overallProgress = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;

            // 8. تجهيز بيانات المخططات
            $projectProgressData = [
                'labels' => array_column($projectsWithData, 'name'),
                'data' => array_column($projectsWithData, 'progress')
            ];

            // حساب توزيع الحالات
            $statusCounts = [
                'active' => 0,
                'completed' => 0,
                'pending' => 0
            ];

            foreach ($projectsWithData as $project) {
                if (isset($statusCounts[$project['status']])) {
                    $statusCounts[$project['status']]++;
                }
            }

            $projectStatusData = [
                $statusCounts['active'],
                $statusCounts['completed'],
                $statusCounts['pending']
            ];

            Log::info('==== FILTER COMPLETED SUCCESSFULLY ====');

            return response()->json([
                'success' => true,
                'itemsCount' => $itemsCount,
                'dailyFormsCount' => $dailyFormsCount,
                'projectsCount' => $projectsCount,
                'progress' => $overallProgress,
                'projectProgressData' => $projectProgressData,
                'projectStatusData' => $projectStatusData,
                'projects' => $projectsWithData
            ]);

        } catch (\Exception $e) {
            Log::error('FILTER ERROR: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile());
            Log::error('Line: ' . $e->getLine());
            Log::error('Trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error filtering data: ' . $e->getMessage()
            ], 500);
        }
    }
    
    private function calculateOverallProgress()
    {
        $totalQuantity = ProjectItem::sum('total_quantity');
        $completedQuantity = DailyProgress::sum('quantity');

        return $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
    }

    private function getProjectProgressData()
    {
        $projects = Project::with(['items', 'dailyProgress'])->get();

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

    private function getProjectStatusData()
    {
        return [
            Project::where('status', 'active')->count(),
            Project::where('status', 'completed')->count(),
            Project::where('status', 'pending')->count()
        ];
    }
}
