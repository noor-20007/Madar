<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\WorkItem;
use App\Models\Employee;
use App\Models\ProjectTemplate;
use App\Models\ProjectType;
use App\Models\WorkItemCategory;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Requests\ProjectProgressRequest;
use App\Services\ProjectService;
use App\Repositories\ProjectRepository;
use App\Repositories\EmployeeRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Rap2hpoutre\FastExcel\FastExcel;
use Carbon\Carbon;

class ProjectController extends Controller
{
    protected ProjectService $projectService;
    protected ProjectRepository $projectRepository;
    protected EmployeeRepository $employeeRepository;

    public function __construct(
        ProjectService $projectService,
        ProjectRepository $projectRepository,
        EmployeeRepository $employeeRepository
    ) {
        $this->projectService = $projectService;
        $this->projectRepository = $projectRepository;
        $this->employeeRepository = $employeeRepository;
    }

    /**
     * عرض قائمة المشاريع
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin') || $user->hasRole('manager')) {
            // الأدمن والمدير يشوفوا كل المشاريع النشطة
            $projects = $this->projectRepository->getAllActive();
        } else {
            // باقي المستخدمين يشوفوا المشاريع المرتبطة بيهم (user_id يستخدم كـ employee_id)
            $projects = $this->projectRepository->getByUserId($user->id, false);
        }

        return view('projects.index', compact('projects'));
    }

    /**
     * عرض قائمة المسودات
     */
    public function drafts()
    {
        $user = Auth::user();

        if ($user->hasRole('admin') || $user->hasRole('manager')) {
            // الأدمن والمدير يشوفوا كل المسودات
            $drafts = $this->projectRepository->getAllDrafts();
        } else {
            // باقي المستخدمين يشوفوا المسودات المرتبطة بيهم (user_id يستخدم كـ employee_id)
            $drafts = $this->projectRepository->getByUserId($user->id, true);
        }

        return view('projects.drafts', compact('drafts'));
    }

    /**
     * عرض نموذج إنشاء مشروع جديد
     */
    public function create()
    {
        $clients = Client::orderBy('name')->get();
        $workItems = WorkItem::with('category')->orderBy('name')->get();
        $employees = $this->employeeRepository->getAll();
        $templates = ProjectTemplate::orderBy('name')->get();
        $projectTypes = ProjectType::orderBy('name')->get();
        $categories = WorkItemCategory::with('workItems')->orderBy('name')->get();
        
        // Initialize empty collections for new project
        $projectItems = collect([]);
        $subprojects = collect([]);

        return view('projects.create', compact(
            'clients',
            'workItems',
            'employees',
            'templates',
            'projectTypes',
            'categories',
            'projectItems',
            'subprojects'
        ));
    }

    /**
     * حفظ مشروع جديد
     */
    public function store(StoreProjectRequest $request)
    {
        try {
            $validated = $request->validated();
            $project = $this->projectService->createProject($validated);

            $message = !empty($validated['save_as_draft'])
                ? __('general.draft_saved_successfully')
                : __('general.project_created_successfully');

            return redirect()
                ->route('projects.show', $project)
                ->with('success', $message);

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', __('general.error_creating_project') . ': ' . $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل المشروع
     */
    public function show(Project $project)
    {
        $project = $this->projectRepository->getProjectWithProgress($project);

        // Group items by subproject
        $itemsBySubproject = $project->items->groupBy(function ($item) {
            return $item->subproject_name ?? 'default';
        });

        // Calculate overall progress
        $totalQuantity = $project->items->sum('total_quantity');
        $completedQuantity = $project->items->sum(function ($item) {
            return $item->dailyProgress->sum('quantity');
        });
        $overallProgress = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100, 1) : 0;

        $workItems = WorkItem::with('category')->orderBy('name')->get();
        $employees = $this->employeeRepository->getAll();
        $categories = WorkItemCategory::with('workItems')->orderBy('name')->get();

        return view('projects.show', compact(
            'project',
            'itemsBySubproject',
            'workItems',
            'employees',
            'categories',
            'overallProgress'
        ));
    }

    /**
     * عرض صفحة التقدم اليومي للمشروع
     */
    public function progress(Project $project, ProjectProgressRequest $request)
    {
        try {
            // Get validated dates
            $fromDate = $request->getFromDate()->format('Y-m-d');
            $toDate = $request->getToDate()->format('Y-m-d');

            // Cache key based on project and dates
            $cacheKey = "project_progress_{$project->id}_{$fromDate}_{$toDate}";

            // Try to get from cache, otherwise calculate
            $data = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($project, $fromDate, $toDate) {
                return $this->calculateProjectProgress($project, $fromDate, $toDate);
            });

            return view('projects.progress', $data);

        } catch (\Exception $e) {
            Log::error('Error in project progress report', [
                'project_id' => $project->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'حدث خطأ أثناء تحميل التقرير. الرجاء المحاولة مرة أخرى.');
        }
    }

    /**
     * Calculate project progress data efficiently
     */
    protected function calculateProjectProgress(Project $project, string $fromDate, string $toDate): array
    {
        // Load project with necessary relationships in one query
        $project->load([
            'client',
            'items' => function ($query) {
                $query->with('workItem');
            }
        ]);

        // Get all progress data for project items in one efficient query
        $progressData = DB::table('daily_progress')
            ->select(
                'project_item_id',
                DB::raw("SUM(CASE WHEN progress_date < '{$fromDate}' THEN quantity ELSE 0 END) as previous_progress"),
                DB::raw("SUM(CASE WHEN progress_date BETWEEN '{$fromDate}' AND '{$toDate}' THEN quantity ELSE 0 END) as period_progress"),
                DB::raw("SUM(CASE WHEN progress_date <= '{$toDate}' THEN quantity ELSE 0 END) as total_completed")
            )
            ->whereIn('project_item_id', $project->items->pluck('id'))
            ->whereNull('deleted_at')
            ->groupBy('project_item_id')
            ->get()
            ->keyBy('project_item_id');

        // Attach progress data to items
        $project->items->each(function ($item) use ($progressData) {
            $progress = $progressData->get($item->id);

            $item->previous_progress = $progress ? max((float)$progress->previous_progress, 0) : 0;
            $item->period_progress = $progress ? max((float)$progress->period_progress, 0) : 0;
            $item->total_completed = $progress ? max((float)$progress->total_completed, 0) : 0;

            // Ensure total_completed is sum of previous and period
            if ($item->total_completed != ($item->previous_progress + $item->period_progress)) {
                $item->total_completed = $item->previous_progress + $item->period_progress;
            }

            $item->progress_percentage = $item->total_quantity > 0
                ? min(round(($item->total_completed / $item->total_quantity) * 100, 2), 100)
                : 0;
        });

        // Calculate overall project progress
        $totalProjectQuantity = $project->items->sum('total_quantity');
        $totalCompletedQuantity = $project->items->sum('total_completed');
        $projectProgress = $totalProjectQuantity > 0
            ? min(round(($totalCompletedQuantity / $totalProjectQuantity) * 100, 2), 100)
            : 0;

        // Get project dates
        $projectStartDate = $project->start_date ? Carbon::parse($project->start_date) : Carbon::today();
        $projectEndDate = $project->end_date ? Carbon::parse($project->end_date) : Carbon::today()->addMonth();

        return [
            'project' => $project,
            'projectProgress' => $projectProgress,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'projectStartDate' => $projectStartDate,
            'projectEndDate' => $projectEndDate,
        ];
    }

    /**
     * عرض نموذج تعديل المشروع
     */
    public function edit(Project $project)
    {
        $project->load(['items.workItem', 'employees', 'subprojects']);

        $clients = Client::orderBy('name')->get();
        $workItems = WorkItem::with('category')->orderBy('name')->get();
        $employees = $this->employeeRepository->getAll();
        $projectTypes = ProjectType::orderBy('name')->get();
        $categories = WorkItemCategory::with('workItems')->orderBy('name')->get();
        
        // Pass items and subprojects to the view
        $projectItems = $project->items;
        $subprojects = $project->subprojects;
        
        // 🔍 Debug: تأكد إن الـ IDs موجودة
        \Log::info('===== PROJECT EDIT =====');
        \Log::info('Project ID: ' . $project->id);
        \Log::info('Items to send to view:', [
            'count' => $projectItems->count(),
            'items' => $projectItems->map(function($item) {
                return [
                    'id' => $item->id,
                    'work_item_id' => $item->work_item_id,
                    'work_item_name' => $item->workItem->name ?? 'N/A',
                    'total_quantity' => $item->total_quantity
                ];
            })->toArray()
        ]);

        return view('projects.edit', compact(
            'project',
            'projectItems',
            'subprojects',
            'clients',
            'workItems',
            'employees',
            'projectTypes',
            'categories'
        ));
    }

    /**
     * تحديث المشروع
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        try {
            $validated = $request->validated();
            
            // 🔍 Debug: Log received items with IDs
            \Log::info('===== PROJECT UPDATE REQUEST =====');
            \Log::info('Project ID: ' . $project->id);
            \Log::info('Items received from form:', [
                'count' => count($validated['items'] ?? []),
                'items_summary' => array_map(function($item, $key) {
                    return [
                        'key' => $key,
                        'id' => $item['id'] ?? 'NEW',
                        'work_item_id' => $item['work_item_id'] ?? null,
                        'predecessor' => $item['predecessor'] ?? null
                    ];
                }, $validated['items'] ?? [], array_keys($validated['items'] ?? []))
            ]);
            
            $this->projectService->updateProject($project, $validated);

            $message = !empty($validated['save_as_draft'])
                ? __('general.draft_updated_successfully')
                : __('general.project_updated_successfully');

            return redirect()
                ->route('projects.show', $project)
                ->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Project update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()
                ->withInput()
                ->with('error', __('general.error_updating_project') . ': ' . $e->getMessage());
        }
    }

    /**
     * حذف المشروع
     */
    public function destroy(Project $project)
    {
        try {
            $this->projectService->deleteProject($project);

            return redirect()
                ->route('projects.index')
                ->with('success', __('general.project_deleted_successfully'));

        } catch (\Exception $e) {
            return back()
                ->with('error', __('general.error_deleting_project') . ': ' . $e->getMessage());
        }
    }

    /**
     * نشر المسودة كمشروع فعلي
     */
    public function publish(Project $project)
    {
        $result = $this->projectService->publishDraft($project);

        if (!$result['success']) {
            return back()->with('error', implode('<br>', $result['errors']));
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', __('general.project_published_successfully'));
    }

    /**
     * نسخ المشروع
     */
    public function copy(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            $newProject = $this->projectService->copyProject($project, $request->name);

            return redirect()
                ->route('projects.edit', $newProject)
                ->with('success', __('general.project_copied_successfully'));

        } catch (\Exception $e) {
            return back()
                ->with('error', __('general.error_copying_project') . ': ' . $e->getMessage());
        }
    }

    /**
     * تصدير بيانات المشروع إلى Excel
     */
    public function export(Project $project, Request $request)
    {
        try {
            $toDate = $request->input('to_date', Carbon::today()->format('Y-m-d'));
            $fromDate = $request->input('from_date', Carbon::parse($toDate)->subWeek()->format('Y-m-d'));

            $project->load([
                'items.workItem',
                'items.dailyProgress' => function ($query) use ($fromDate, $toDate) {
                    $query->whereBetween('progress_date', [$fromDate, $toDate])
                        ->with('employee');
                }
            ]);

            $data = [];

            foreach ($project->items as $item) {
                $data[] = [
                    'رقم البند' => $item->id,
                    'اسم البند' => $item->workItem->name ?? '-',
                    'الكمية الكلية' => $item->total_quantity ?? 0,
                    'الكمية المنفذة' => $item->completed_quantity ?? 0,
                    'الكمية المتبقية' => $item->remaining_quantity ?? 0,
                    'نسبة الإنجاز' => $item->total_quantity > 0
                        ? round(($item->completed_quantity / $item->total_quantity) * 100, 2) . '%'
                        : '0%',
                    'تاريخ البداية' => $item->start_date,
                    'تاريخ النهاية' => $item->end_date,
                ];

                foreach ($item->dailyProgress as $progress) {
                    $data[] = [
                        'التاريخ' => $progress->progress_date,
                        'الموظف' => $progress->employee->name ?? '-',
                        'الكمية المنفذة' => $progress->quantity,
                        'ملاحظات' => $progress->notes ?? '-',
                    ];
                }
            }

            $fileName = 'project_' . $project->id . '_' . Carbon::now()->format('Y-m-d') . '.xlsx';

            return (new FastExcel(collect($data)))->download($fileName);

        } catch (\Exception $e) {
            return back()->with('error', __('general.error_exporting') . ': ' . $e->getMessage());
        }
    }

    /**
     * الحصول على تفاصيل قالب المشروع
     */
    public function getTemplate($templateId)
    {
        try {
            $template = ProjectTemplate::with('items.workItem')->findOrFail($templateId);

            return response()->json([
                'success' => true,
                'template' => $template
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * الحصول على تفاصيل بند العمل
     */
    public function getWorkItem($workItemId)
    {
        try {
            $workItem = WorkItem::findOrFail($workItemId);

            return response()->json([
                'success' => true,
                'workItem' => $workItem
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }
}
