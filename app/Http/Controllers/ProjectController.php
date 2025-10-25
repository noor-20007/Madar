<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;
use App\Models\WorkItem;
use App\Models\ProjectItem;
use App\Models\Employee;
use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use Illuminate\Http\Request;
use App\Models\ProjectType;
use Carbon\Traits\Boundaries;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\DailyProgress;
use App\Models\WorkItemCategory;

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
                'SL',
                'Activity Description',
                'Total Quantity',
                'Unit',
                'Planned Qty',
                'Planned %',
                'Actual Qty',
                'Actual %', // Previous
                'Planned Qty',
                'Planned %',
                'Actual Qty',
                'Actual %', // Current
                'Planned Qty',
                'Planned %',
                'Actual Qty',
                'Actual %', // Completed
                'Qty Remaining',
                '% Remaining',
                'Target Completion Date'
            ];

            $exportData[] = [
                '',
                '',
                '',
                '',
                'Previous',
                'Previous',
                'Previous',
                'Previous', // Previous section
                'Current',
                'Current',
                'Current',
                'Current', // Current section
                'Completed',
                'Completed',
                'Completed',
                'Completed', // Completed section
                '',
                '',
                '' // Remaining and target date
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
        $this->middleware('can:projects-create')->only(['create', 'store']);
        // Temporarily disabled for testing
        // $this->middleware('can:projects-edit')->only(['edit','update']);
        $this->middleware('can:projects-delete')->only('destroy');
        $this->middleware('can:projects-view')->only('show');
        // Note: saveAsTemplate middleware is handled in routes/web.php
    }

    public function index()
    {
        if (
            Auth::user()->hasRole('admin') ||
            Auth::user()->hasRole('manager') ||
            Auth::user()->can('projects-view-all')
        ) {
            $projects = Project::with('client')
                ->where('is_draft', false)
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
                    ->where('is_draft', false)
                    ->with('client')
                    ->withCount('items')
                    ->latest()
                    ->get();
            }
        }

        return view('projects.index', compact('projects'));
    }

    public function drafts()
    {
        if (
            Auth::user()->hasRole('admin') ||
            Auth::user()->hasRole('manager') ||
            Auth::user()->can('projects-view-all')
        ) {
            $drafts = Project::with('client')
                ->where('is_draft', true)
                ->withCount('items')
                ->latest()
                ->get();
        } else {
            $employee = Auth::user()->employee;

            if (!$employee) {
                $drafts = collect();
            } else {
                $drafts = Project::whereHas('employees', function ($query) use ($employee) {
                    $query->where('employee_id', $employee->id);
                })
                    ->where('is_draft', true)
                    ->with('client')
                    ->withCount('items')
                    ->latest()
                    ->get();
            }
        }

        $draftsCount = Project::where('is_draft', true)->count();

        return view('projects.drafts', compact('drafts', 'draftsCount'));
    }
    public function create()
    {
        // Load only essential fields to reduce memory usage
        $clients = Client::select('id', 'name')->orderBy('name')->get();
        $employees = Employee::select('id', 'name', 'position')->orderBy('name')->get();
        $projectTypes = ProjectType::select('id', 'name')->orderBy('name')->get();

        // Load work items with their categories - using proper eager loading to avoid N+1
        // PRODUCTION FIX: Limit to 100 items for immediate performance improvement
        $workItems = WorkItem::select('id', 'name', 'unit', 'order', 'category_id', 'description')
            ->with(['category:id,name'])
            ->orderBy('order')
            ->limit(100)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'unit' => $item->unit,
                    'order' => $item->order,
                    'category_id' => $item->category_id,
                    'category' => $item->category ? $item->category->name : '',
                    'description' => $item->description,
                ];
            });

        $totalWorkItems = WorkItem::count();

        // Load categories with work items using proper eager loading (FIX for N+1 problem)
        $categories = WorkItemCategory::select('id', 'name')
            ->with(['workItems' => function ($query) {
                $query->select('id', 'name', 'unit', 'order', 'category_id', 'description')
                    ->orderBy('order')
                    ->limit(50); // Limit items per category
            }])
            ->orderBy('name')
            ->get();

        // Load only basic template info - items will be loaded via AJAX when needed
        $projectTemplates = ProjectTemplate::select('id', 'name', 'description', 'status', 'project_type_id')
            ->withCount('items')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        // Load drafts as templates
        $projectDrafts = Project::select('id', 'name', 'description')
            ->where('is_draft', true)
            ->withCount('items')
            ->orderBy('name')
            ->get();

        // Combine both into array for the view
        $templates = [];

        foreach ($projectTemplates as $template) {
            $templates[] = [
                'id' => $template->id,
                'name' => $template->name,
                'description' => $template->description,
                'items_count' => $template->items_count,
                'type' => 'template'
            ];
        }

        foreach ($projectDrafts as $draft) {
            $templates[] = [
                'id' => $draft->id,
                'name' => $draft->name . ' (مسودة)',
                'description' => $draft->description,
                'items_count' => $draft->items_count,
                'type' => 'draft'
            ];
        }

        // Set null project and empty projectItems for create mode
        $project = null;
        $projectItems = [];

        return view('projects.create', compact('clients', 'workItems', 'employees', 'templates', 'projectTypes', 'categories', 'totalWorkItems', 'project', 'projectItems'));
    }

    public function edit(Project $project)
    {
        // تحميل البيانات الأساسية فقط مع الفئات
        $project->load([
            'items.workItem.category',  // تحميل الفئة لكل work item
            'employees',
            'client',
            'type'
        ]);

        // Clean invalid predecessor data in database first
        $project->items()->where('predecessor', 'like', 'item_%')->update(['predecessor' => null]);
        $project->items()->where('predecessor', 'like', '%_%_%')->update(['predecessor' => null]);

        // Reload items after cleaning
        $project->load('items.workItem.category');

        // Debug: Log predecessor data from database
        \Log::info('=== EDIT: Project Items Predecessors ===', [
            'project_id' => $project->id,
            'items' => $project->items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'work_item_id' => $item->work_item_id,
                    'predecessor' => $item->predecessor,
                    'predecessor_type' => gettype($item->predecessor)
                ];
            })->toArray()
        ]);

        // Prepare project items for JavaScript
        $projectItems = $project->items->map(function ($item, $index) use ($project) {
            return [
                'id' => $item->id,
                'work_item_id' => $item->work_item_id,
                'total_quantity' => $item->total_quantity,
                'estimated_daily_qty' => $item->estimated_daily_qty,
                'duration' => $item->duration,
                'predecessor' => $item->predecessor, // Use actual predecessor from database
                'dependency_type' => $item->dependency_type,
                'lag' => $item->lag,
                'notes' => $item->notes,
                'subproject_name' => $item->subproject_name,
                'item_label' => $item->item_label,
                'start_date' => $item->start_date,
                'end_date' => $item->end_date,
                'work_item' => [
                    'id' => $item->workItem->id,
                    'name' => $item->workItem->name,
                    'unit' => $item->workItem->unit,
                    'category' => $item->workItem->category ? $item->workItem->category->name : ''
                ]
            ];
        });

        // Load only essential fields to reduce memory usage
        $clients = Client::select('id', 'name')->orderBy('name')->get();
        $employees = Employee::select('id', 'name', 'position')->orderBy('name')->get();
        $projectTypes = ProjectType::select('id', 'name')->orderBy('name')->get();

        // Load work items with their categories - using proper eager loading to avoid N+1
        $workItems = WorkItem::select('id', 'name', 'unit', 'order', 'category_id', 'description')
            ->with(['category:id,name'])
            ->orderBy('order')
            ->limit(100)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'unit' => $item->unit,
                    'order' => $item->order,
                    'category_id' => $item->category_id,
                    'category' => $item->category ? $item->category->name : '',
                    'description' => $item->description,
                ];
            });

        // Add work items from current project to the list (in case they're not in the limited query)
        foreach ($project->items as $projectItem) {
            if ($projectItem->workItem) {
                $found = $workItems->firstWhere('id', $projectItem->work_item_id);
                if (!$found) {
                    $workItems->push([
                        'id' => $projectItem->workItem->id,
                        'name' => $projectItem->workItem->name,
                        'unit' => $projectItem->workItem->unit,
                        'order' => $projectItem->workItem->order ?? 999,
                        'category_id' => $projectItem->workItem->category_id,
                        'category' => $projectItem->workItem->category ? $projectItem->workItem->category->name : '',
                        'description' => $projectItem->workItem->description,
                    ]);
                }
            }
        }

        $totalWorkItems = WorkItem::count();

        // Load categories with work items using proper eager loading (FIX for N+1 problem)
        $categories = WorkItemCategory::select('id', 'name')
            ->with(['workItems' => function ($query) {
                $query->select('id', 'name', 'unit', 'order', 'category_id', 'description')
                    ->orderBy('order')
                    ->limit(50);
            }])
            ->orderBy('name')
            ->get();

        // Load only basic template info - items will be loaded via AJAX when needed
        $projectTemplates = ProjectTemplate::select('id', 'name', 'description', 'status', 'project_type_id')
            ->withCount('items')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        // Load drafts as templates (excluding current project if it's a draft)
        $projectDrafts = Project::select('id', 'name', 'description')
            ->where('is_draft', true)
            ->where('id', '!=', $project->id)
            ->withCount('items')
            ->orderBy('name')
            ->get();

        // Combine both into array for the view
        $templates = [];

        foreach ($projectTemplates as $template) {
            $templates[] = [
                'id' => $template->id,
                'name' => $template->name,
                'description' => $template->description,
                'items_count' => $template->items_count,
                'type' => 'template'
            ];
        }

        foreach ($projectDrafts as $draft) {
            $templates[] = [
                'id' => $draft->id,
                'name' => $draft->name . ' (مسودة)',
                'description' => $draft->description,
                'items_count' => $draft->items_count,
                'type' => 'draft'
            ];
        }

        // Load subprojects data
        $subprojects = $project->subprojects()->get()->map(function ($subproject) {
            return [
                'name' => $subproject->name,
                'start_date' => $subproject->start_date ? (is_string($subproject->start_date) ? $subproject->start_date : $subproject->start_date->format('Y-m-d')) : null,
                'end_date' => $subproject->end_date ? (is_string($subproject->end_date) ? $subproject->end_date : $subproject->end_date->format('Y-m-d')) : null,
                'total_quantity' => $subproject->total_quantity
            ];
        });

        return view('projects.edit', compact(
            'project',
            'projectItems',
            'clients',
            'workItems',
            'employees',
            'templates',
            'projectTypes',
            'categories',
            'totalWorkItems',
            'subprojects'
        ));
    }

    public function store(Request $request)
    {
        \Log::info('Project Form Data:', $request->all());
        \Log::info('Raw Request Items:', $request->input('items'));

        // تحديد إذا كان draft أو مشروع كامل
        $isDraft = $request->input('save_as_draft') === '1';

        // Validation مخففة للـ draft - كل الحقول اختيارية ما عدا الاسم
        if ($isDraft) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'client_id' => 'nullable|exists:clients,id',
                'status' => 'nullable|in:active,completed,pending',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'description' => 'nullable|string',
                'working_zone' => 'nullable|string|max:255',
                'project_type_id' => 'nullable|exists:project_types,id',
                'working_days' => 'nullable|integer|min:1|max:7',
                'daily_work_hours' => 'nullable|integer|min:1|max:24',
                'weekly_holidays' => 'nullable|string',
                'items' => 'nullable|array',
                'items.*.work_item_id' => 'nullable|exists:work_items,id',
                'items.*.total_quantity' => 'nullable|numeric|min:0',
                'items.*.estimated_daily_qty' => 'nullable|numeric|min:0',
                'items.*.duration' => 'nullable|integer|min:0',
                'items.*.predecessor' => 'nullable|string',
                'items.*.start_date' => 'nullable|date',
                'items.*.end_date' => 'nullable|date|after_or_equal:items.*.start_date',
                'items.*.dependency_type' => 'nullable|in:end_to_start,start_to_start',
                'items.*.lag' => 'nullable|integer',
                'items.*.notes' => 'nullable|string',
                'items.*.subproject_name' => 'nullable|string|max:255',
                'employees' => 'nullable|array',
                'employees.*' => 'nullable|exists:employees,id',
            ]);
        } else {
            // الـ validation الكامل للمشروع العادي
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'client_id' => 'required|exists:clients,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'status' => 'required|in:active,completed,pending',
                'working_zone' => 'required|string|max:255',
                'project_type_id' => 'required|exists:project_types,id',
                'working_days' => 'required|integer|min:1|max:7',
                'daily_work_hours' => 'required|integer|min:1|max:24',
                'weekly_holidays' => 'nullable|string',
                'items' => 'required|array|min:1',
                'items.*.work_item_id' => 'required|exists:work_items,id',
                'items.*.total_quantity' => 'required|numeric',
                'items.*.estimated_daily_qty' => 'required|numeric',
                'items.*.duration' => 'nullable|integer|min:0',
                'items.*.predecessor' => 'nullable|string',
                'items.*.start_date' => 'required|date',
                'items.*.end_date' => 'required|date|after_or_equal:items.*.start_date',
                'items.*.dependency_type' => 'nullable|in:end_to_start,start_to_start',
                'items.*.lag' => 'nullable|integer',
                'items.*.notes' => 'nullable|string',
                'items.*.subproject_name' => 'nullable|string|max:255',
                'employees' => 'required|array|min:1',
                'employees.*' => 'exists:employees,id',
            ]);
        }

        \Log::info('Validated Data:', $validated);

        // إنشاء المشروع
        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'client_id' => $validated['client_id'] ?? null,
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'status' => $validated['status'] ?? 'pending',
            'working_zone' => $validated['working_zone'] ?? null,
            'project_type_id' => $validated['project_type_id'] ?? null,
            'working_days' => $validated['working_days'] ?? 6,
            'daily_work_hours' => $validated['daily_work_hours'] ?? 8,
            'weekly_holidays' => $validated['weekly_holidays'] ?? '',
            'is_draft' => $isDraft,
        ]);

        // إضافة البنود (إذا موجودة)
        if (isset($validated['items']) && is_array($validated['items'])) {
            $order = 0;
            $itemMapping = []; // Map temporary IDs to real project_item IDs

            // First pass: Create all items without predecessors
            foreach ($validated['items'] as $itemId => $item) {
                // تخطي البنود الفارغة في حالة المسودة
                if ($isDraft && empty($item['work_item_id'])) {
                    continue;
                }

                // الحصول على lag من work_item إذا لم يتم تحديده في الفورم
                $lag = $item['lag'] ?? 0;
                if ($lag === '' || $lag === null) {
                    $workItem = WorkItem::find($item['work_item_id']);
                    $lag = $workItem->lag ?? 0;
                }

                // استخدام تواريخ افتراضية للمسودة إذا كانت null
                $startDate = $item['start_date'] ?? $validated['start_date'] ?? now()->format('Y-m-d');
                $endDate = $item['end_date'] ?? $validated['end_date'] ?? now()->addDays(30)->format('Y-m-d');

                $projectItem = $project->items()->create([
                    'work_item_id' => $item['work_item_id'],
                    'total_quantity' => $item['total_quantity'] ?? 0,
                    'estimated_daily_qty' => $item['estimated_daily_qty'] ?? 0,
                    'duration' => $item['duration'] ?? 0,
                    'completed_quantity' => 0,
                    'remaining_quantity' => $item['total_quantity'] ?? 0,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'planned_end_date' => $endDate,
                    'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                    'lag' => (int)($lag ?? 0),
                    'notes' => $item['notes'] ?? null,
                    'subproject_name' => $item['subproject_name'] ?? null,
                    'item_order' => $order++,
                ]);

                // Store mapping from temporary ID to real project_item_id
                $itemMapping[$itemId] = $projectItem->id;
            }

            // Second pass: Update predecessors with real project_item_ids
            // Note: predecessor was NOT included in create() to avoid null values
            // Now we set the actual predecessor IDs after all items are created
            \Log::info('===== Store: PREDECESSOR PROCESSING START =====');
            \Log::info('Store: Item Mapping', ['mapping' => $itemMapping]);
            \Log::info('Store: Raw Request Items', ['items' => $request->input('items')]);
            \Log::info('Store: All validated items', ['items' => $validated['items']]);

            foreach ($validated['items'] as $itemId => $item) {
                \Log::info('Store: Checking item', [
                    'item_key' => $itemId,
                    'has_predecessor' => !empty($item['predecessor']),
                    'predecessor_value' => $item['predecessor'] ?? 'NULL',
                    'exists_in_mapping' => isset($itemMapping[$itemId])
                ]);

                // Clean predecessor value (remove empty strings and extract numeric part)
                $predecessorValue = isset($item['predecessor']) && $item['predecessor'] !== '' ? $item['predecessor'] : null;
                \Log::info('Store: Predecessor value check', [
                    'item_id' => $itemId,
                    'has_predecessor_key' => isset($item['predecessor']),
                    'predecessor_raw_value' => $item['predecessor'] ?? 'NOT_SET',
                    'predecessor_cleaned_value' => $predecessorValue,
                    'is_empty' => empty($predecessorValue)
                ]);
                if ($predecessorValue && isset($itemMapping[$itemId])) {
                    $projectItemId = (int)$itemMapping[$itemId];
                    
                    // Extract numeric ID from string like "project_39" or keep if already numeric
                    $predecessorTempId = $predecessorValue;
                    if (is_string($predecessorValue) && strpos($predecessorValue, 'project_') === 0) {
                        $predecessorTempId = str_replace('project_', '', $predecessorValue);
                    }

                    \Log::info('Store: Processing predecessor', [
                        'item_key' => $itemId,
                        'project_item_id' => $projectItemId,
                        'predecessor_temp_id' => $predecessorTempId,
                        'predecessor_type' => gettype($predecessorTempId),
                        'predecessor_exists_in_mapping' => isset($itemMapping[$predecessorTempId]),
                        'all_mapping_keys' => array_keys($itemMapping)
                    ]);

                    // Resolve real predecessor ID
                    $realPredecessorId = null;
                    
                    // Check if predecessorTempId exists directly in mapping
                    if (isset($itemMapping[$predecessorTempId])) {
                        $realPredecessorId = (int)$itemMapping[$predecessorTempId];
                        \Log::info('Store: Found direct mapping', ['key' => $predecessorTempId, 'value' => $realPredecessorId]);
                    } else {
                        // Search for the predecessor in all items to find its work_item_id
                        foreach ($validated['items'] as $searchItemId => $searchItem) {
                            if ($searchItemId === $predecessorTempId) {
                                // Found the predecessor item, now find its project_item_id
                                if (isset($itemMapping[$searchItemId])) {
                                    $realPredecessorId = (int)$itemMapping[$searchItemId];
                                    \Log::info('Store: Found predecessor via search', [
                                        'predecessor_key' => $predecessorTempId,
                                        'predecessor_work_item_id' => $searchItem['work_item_id'] ?? 'unknown',
                                        'real_predecessor_id' => $realPredecessorId
                                    ]);
                                    break;
                                }
                            }
                        }
                    }

                    if ($realPredecessorId) {
                        \Log::info('Store: Converting predecessor', [
                            'project_item_id' => $projectItemId,
                            'temp_predecessor_id' => $predecessorTempId,
                            'real_predecessor_id' => $realPredecessorId
                        ]);

                        // Update the project item with real predecessor ID (ensure integer)
                        $affected = ProjectItem::where('id', $projectItemId)
                            ->update(['predecessor' => (int)$realPredecessorId]);

                        \Illuminate\Support\Facades\Log::info('Store: Predecessor update result', [
                            'project_item_id' => $projectItemId,
                            'affected_rows' => $affected,
                            'predecessor_set_to' => $realPredecessorId
                        ]);

                        // Verify the update
                        $verifyItem = ProjectItem::find($projectItemId);
                        \Log::info('Store: Verification after update', [
                            'project_item_id' => $projectItemId,
                            'predecessor_in_db' => $verifyItem ? $verifyItem->predecessor : 'not found'
                        ]);
                    } else {
                        \Log::warning('Store: Predecessor not found', [
                            'item_key' => $itemId,
                            'project_item_id' => $projectItemId,
                            'predecessor_temp_id' => $predecessorTempId,
                            'is_numeric' => is_numeric($predecessorTempId),
                            'available_keys' => array_keys($itemMapping)
                        ]);
                    }
                }
            }
        }

        // ربط الموظفين (إذا موجودين)
        if (isset($validated['employees']) && is_array($validated['employees'])) {
            $project->employees()->sync($validated['employees']);
        }

        // Save subprojects data
        if ($request->has('subprojects') && is_array($request->input('subprojects'))) {
            foreach ($request->input('subprojects') as $subprojectData) {
                if (!empty($subprojectData['name'])) {
                    \App\Models\Subproject::updateOrCreate(
                        [
                            'project_id' => $project->id,
                            'name' => $subprojectData['name']
                        ],
                        [
                            'start_date' => $subprojectData['start_date'] ?? null,
                            'end_date' => $subprojectData['end_date'] ?? null,
                            'total_quantity' => $subprojectData['total_quantity'] ?? 0,
                        ]
                    );
                }
            }
        }

        if ($isDraft) {
            return redirect()
                ->route('projects.drafts')
                ->with('success', __('general.draft_saved_successfully'));
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', __('general.project_created_successfully'));
    }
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
            'items.workItem.category',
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


    public function update(Request $request, Project $project)
    {
        // تحديد نوع الحفظ
        $isDraft = $request->has('save_as_draft') && $request->input('save_as_draft') === '1';

        \Log::info('Save type detected:', [
            'is_draft' => $isDraft,
            'save_as_draft' => $request->input('save_as_draft'),
            'save_type' => $request->input('save_type')
        ]);
        // Validation مخففة للـ draft - كل الحقول اختيارية ما عدا الاسم
        if ($isDraft) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'client_id' => 'required|exists:clients,id',
                'status' => 'nullable|in:active,completed,pending',
                'project_type_id' => 'nullable|exists:project_types,id',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
                'description' => 'nullable|string',
                'working_days' => 'nullable|integer|min:1|max:7',
                'daily_work_hours' => 'nullable|integer|min:1|max:24',
                'weekly_holidays' => 'nullable|string',
                'working_zone' => 'nullable|string|max:255',
                'employees' => 'nullable|array',
                'employees.*' => 'nullable|exists:employees,id',
                'items' => 'nullable|array',
                'items.*.work_item_id' => 'nullable|exists:work_items,id',
                'items.*.total_quantity' => 'nullable|numeric|min:0',
                'items.*.estimated_daily_qty' => 'nullable|numeric|min:0',
                'items.*.duration' => 'nullable|integer|min:0',
                'items.*.predecessor' => 'nullable|string',
                'items.*.dependency_type' => 'nullable|in:end_to_start,start_to_start',
                'items.*.lag' => 'nullable|integer',
                'items.*.notes' => 'nullable|string',
                'items.*.subproject_name' => 'nullable|string|max:255',
                'items.*.start_date' => 'nullable|date',
                'items.*.end_date' => 'nullable|date|after_or_equal:items.*.start_date',
            ]);
        } else {
            // الـ validation الكامل للتحديث العادي
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'client_id' => 'required|exists:clients,id',
                'status' => 'required|in:pending,active,completed',
                'project_type_id' => 'required|exists:project_types,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'description' => 'nullable|string',
                'working_days' => 'required|integer|min:1|max:7',
                'daily_work_hours' => 'required|integer|min:1|max:24',
                'weekly_holidays' => 'nullable|string',
                'working_zone' => 'required|string|max:255',
                'employees' => 'required|array|min:1',
                'employees.*' => 'exists:employees,id',
                'items' => 'required|array|min:1',
                'items.*.work_item_id' => 'required|exists:work_items,id',
                'items.*.total_quantity' => 'required|numeric|min:0',
                'items.*.estimated_daily_qty' => 'required|numeric|min:0',
                'items.*.duration' => 'nullable|integer|min:0',
                'items.*.predecessor' => 'nullable|string',
                'items.*.dependency_type' => 'nullable|in:end_to_start,start_to_start',
                'items.*.lag' => 'nullable|integer',
                'items.*.notes' => 'nullable|string',
                'items.*.subproject_name' => 'nullable|string|max:255',
                'items.*.start_date' => 'required|date',
                'items.*.end_date' => 'required|date|after_or_equal:items.*.start_date',
            ]);
        }

        \Log::info('Validated data:', $validated);

        DB::transaction(function () use ($request, $project, $validated, $isDraft) {
            // Update project basic info
            $project->update([
                'name' => $validated['name'],
                'client_id' => $validated['client_id'],
                'status' => $validated['status'] ?? 'pending',
                'project_type_id' => $validated['project_type_id'] ?? null,
                'start_date' => $validated['start_date'] ?? null,
                'end_date' => $validated['end_date'] ?? null,
                'description' => $validated['description'] ?? null,
                'working_days' => $validated['working_days'] ?? 6,
                'daily_work_hours' => $validated['daily_work_hours'] ?? 8,
                'weekly_holidays' => $validated['weekly_holidays'] ?? '',
                'working_zone' => $validated['working_zone'] ?? null,
                'is_draft' => $isDraft,
            ]);

            // Sync employees (إذا موجودين)
            if (isset($validated['employees']) && is_array($validated['employees'])) {
                $project->employees()->sync($validated['employees']);
            } elseif ($isDraft) {
                // للمسودة، لا نحذف الموظفين إذا لم يتم إرسالهم
            } else {
                // للتحديث العادي، إذا لم يتم إرسال موظفين نستخدم مصفوفة فارغة
                $project->employees()->sync([]);
            }

            // التعامل مع البنود - التحديث بدلاً من الحذف الكامل
            if (isset($validated['items']) && is_array($validated['items'])) {
                $existingItemIds = [];
                $itemMapping = []; // Map temporary IDs or array keys to real project_item IDs
                $order = 0;

                // حذف جميع البنود الحالية أولاً لتجنب التداخل
                $project->items()->delete();

                // First pass: Create all items without predecessors
                foreach ($validated['items'] as $itemKey => $itemData) {
                    // تخطي البنود الفارغة في حالة المسودة
                    if ($isDraft && empty($itemData['work_item_id'])) {
                        continue;
                    }

                    // إنشاء item جديد دائماً (بعد حذف القديمة)
                    $newItem = ProjectItem::create([
                        'project_id' => $project->id,
                        'work_item_id' => $itemData['work_item_id'],
                        'total_quantity' => $itemData['total_quantity'] ?? 0,
                        'estimated_daily_qty' => $itemData['estimated_daily_qty'] ?? 0,
                        'duration' => $itemData['duration'] ?? 0,
                        'completed_quantity' => 0,
                        'remaining_quantity' => $itemData['total_quantity'] ?? 0,
                        'dependency_type' => $itemData['dependency_type'] ?? 'end_to_start',
                        'lag' => $itemData['lag'] ?? 0,
                        'notes' => $itemData['notes'] ?? null,
                        'subproject_name' => $itemData['subproject_name'] ?? null,
                        'item_order' => $order,
                        'start_date' => $itemData['start_date'] ?? null,
                        'end_date' => $itemData['end_date'] ?? null,
                        'planned_end_date' => $itemData['end_date'] ?? null,
                    ]);

                    $existingItemIds[] = $newItem->id;
                    $itemMapping[$itemKey] = $newItem->id;

                    $order++;
                }

                // Second pass: Update predecessors with real project_item_ids
                \Log::info('===== Update: PREDECESSOR PROCESSING START =====');
                \Log::info('Update: Item Mapping', ['mapping' => $itemMapping]);
                \Log::info('Update: All validated items', ['items' => $validated['items']]);

                foreach ($validated['items'] as $itemKey => $itemData) {
                    \Log::info('Update: Checking item', [
                        'item_key' => $itemKey,
                        'has_predecessor' => !empty($itemData['predecessor']),
                        'predecessor_value' => $itemData['predecessor'] ?? 'NULL',
                        'exists_in_mapping' => isset($itemMapping[$itemKey])
                    ]);

                    // Clean predecessor value (remove empty strings and extract numeric part)
                    $predecessorValue = isset($itemData['predecessor']) && $itemData['predecessor'] !== '' ? $itemData['predecessor'] : null;

                    if ($predecessorValue && isset($itemMapping[$itemKey])) {
                        $projectItemId = (int)$itemMapping[$itemKey];
                        
                        // Extract numeric ID from string like "project_39" or keep if already numeric
                        $predecessorKey = $predecessorValue;
                        if (is_string($predecessorValue) && strpos($predecessorValue, 'project_') === 0) {
                            $predecessorKey = str_replace('project_', '', $predecessorValue);
                        }

                        // Resolve the real predecessor ID from the mapping
                        $realPredecessorId = null;

                        \Log::info('Update: Processing predecessor', [
                            'item_key' => $itemKey,
                            'project_item_id' => $projectItemId,
                            'original_predecessor_value' => $predecessorValue,
                            'predecessor_key' => $predecessorKey,
                            'predecessor_type' => gettype($predecessorKey),
                            'predecessor_exists_in_mapping' => isset($itemMapping[$predecessorKey]),
                            'all_mapping_keys' => array_keys($itemMapping),
                            'mapping_values' => array_values($itemMapping)
                        ]);

                        // Try different approaches to find the predecessor
                        $realPredecessorId = null;
                        if (isset($itemMapping[$predecessorKey])) {
                            // Case 1: Direct mapping match
                            $realPredecessorId = (int)$itemMapping[$predecessorKey];
                            \Log::info('Update: Found direct mapping', ['key' => $predecessorKey, 'value' => $realPredecessorId]);
                        } elseif (is_numeric($predecessorKey)) {
                            // Case 2: Numeric ID (from edited project)
                            $realPredecessorId = (int)$predecessorKey;
                            \Log::info('Update: Using numeric ID', ['id' => $realPredecessorId]);
                        } else {
                            // Case 3: Try to find by partial match in keys
                            foreach ($itemMapping as $key => $value) {
                                if (strpos($key, $predecessorKey) !== false || strpos($predecessorKey, $key) !== false) {
                                    $realPredecessorId = (int)$value;
                                    \Log::info('Update: Found partial match', ['search' => $predecessorKey, 'found_key' => $key, 'value' => $realPredecessorId]);
                                    break;
                                }
                            }
                        }

                        // Update the predecessor if we found a valid ID (ensure integer)
                        if ($realPredecessorId) {
                            ProjectItem::where('id', $projectItemId)
                                ->update(['predecessor' => (int)$realPredecessorId]);

                            \Log::info('✅ Predecessor updated', [
                                'project_item_id' => $projectItemId,
                                'predecessor_key' => $predecessorKey,
                                'predecessor_id' => $realPredecessorId,
                            ]);
                        } else {
                            \Log::warning('⚠️ Could not resolve predecessor', [
                                'project_item_id' => $projectItemId,
                                'predecessor_key' => $predecessorKey,
                                'available_keys' => array_keys($itemMapping)
                            ]);
                        }
                    }
                }

                // لا حاجة لحذف البنود هنا لأننا حذفناها في البداية
            } elseif (!$isDraft) {
                // للتحديث العادي فقط، إذا لم يتم إرسال بنود نحذف البنود الحالية
                $project->items()->delete();
            }

            // إعادة حساب تاريخ الانتهاء بناءً على البنود (إذا كان هناك بنود)
            if ($project->items()->exists()) {
                $maxEndDate = $project->items()->max('end_date');
                if ($maxEndDate) {
                    $project->update(['end_date' => $maxEndDate]);
                }
            }
        });

        // Save subprojects data
        if ($request->has('subprojects') && is_array($request->input('subprojects'))) {
            foreach ($request->input('subprojects') as $subprojectData) {
                if (!empty($subprojectData['name'])) {
                    \App\Models\Subproject::updateOrCreate(
                        [
                            'project_id' => $project->id,
                            'name' => $subprojectData['name']
                        ],
                        [
                            'start_date' => $subprojectData['start_date'] ?? null,
                            'end_date' => $subprojectData['end_date'] ?? null,
                            'total_quantity' => $subprojectData['total_quantity'] ?? 0,
                        ]
                    );
                }
            }
        }

        if ($isDraft) {
            return redirect()
                ->route('projects.drafts')
                ->with('success', __('general.draft_updated_successfully'));
        }

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', __('general.project_updated_successfully'));
    }

    public function publishDraft(Project $project)
    {
        if (!$project->is_draft) {
            return back()->with('error', __('general.project_is_not_draft'));
        }

        // Validate that all required data exists
        $errors = [];

        if (!$project->client_id) $errors[] = __('general.client_required');
        if (!$project->start_date) $errors[] = __('general.start_date_required');
        if (!$project->end_date) $errors[] = __('general.end_date_required');
        if (!$project->project_type_id) $errors[] = __('general.project_type_required');
        if (!$project->working_zone) $errors[] = __('general.working_zone_required');
        if ($project->items->count() === 0) $errors[] = __('general.items_required');
        if ($project->employees->count() === 0) $errors[] = __('general.employees_required');

        if (count($errors) > 0) {
            return back()->with('error', implode('<br>', $errors));
        }

        $project->update(['is_draft' => false]);

        return redirect()
            ->route('projects.show', $project->id)
            ->with('success', __('general.draft_published_successfully'));
    }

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

    /**
     * Get project items data for loading in forms (AJAX)
     */
    public function getItemsData(Project $project)
    {
        $project->load(['items.workItem.category']);

        $items = $project->items->map(function ($item) {
            return [
                'id' => $item->id,
                'work_item_id' => $item->work_item_id,
                'total_quantity' => $item->total_quantity,
                'estimated_daily_qty' => $item->estimated_daily_qty,
                'duration' => $item->duration,
                'notes' => $item->notes,
                'subproject_name' => $item->subproject_name,
                'lag' => $item->lag,
                'dependency_type' => $item->dependency_type,
                'start_date' => $item->start_date,
                'end_date' => $item->end_date,
                'work_item' => [
                    'id' => $item->workItem->id,
                    'name' => $item->workItem->name,
                    'unit' => $item->workItem->unit,
                    'category' => $item->workItem->category ? $item->workItem->category->name : ''
                ]
            ];
        });

        return response()->json([
            'success' => true,
            'items' => $items
        ]);
    }

    public function ganttData(Project $project)
    {
        $projectItems = $project->items()
            ->with(['workItem.category', 'dailyProgress'])
            ->orderBy('start_date')
            ->get();

        $ganttData = [];

        foreach ($projectItems as $item) {
            // حساب التقدم الفعلي
            $totalCompleted = $item->dailyProgress->sum('quantity');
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
                'estimated_daily_qty' => $item->estimated_daily_qty,
                'notes' => $item->notes,
                'work_item' => [
                    'id' => $item->workItem->id,
                    'name' => $item->workItem->name,
                    'unit' => $item->workItem->unit,
                    'category' => $item->workItem->category ? $item->workItem->category->name : null,
                    'notes' => $item->workItem->notes ?? null
                ]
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
        // التحقق من وجود المشروع
        if (!$project || !$project->exists) {
            return redirect()->route('projects.index')
                ->with('error', __('general.project_not_found'));
        }

        // تحميل العلاقات المطلوبة مع البيانات الإضافية
        $project->load([
            'client',
            'items.workItem.category',
            'items.dailyProgress' => function ($query) {
                $query->orderBy('progress_date', 'desc');
            },
            'employees.dailyProgress',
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

    private function prepareChartData(Project $project)
    {
        $workItems = $project->items->map(function ($item) {
            return $item->workItem ? $item->workItem->name : __('general.item') . ' #' . $item->id;
        });

        $completionPercentages = $project->items->map(function ($item) {
            return $item->total_quantity > 0
                ? ($item->completed_quantity / $item->total_quantity) * 100
                : 0;
        });

        // بيانات التقدم اليومي للأسبوع الحالي
        $weeklyProgress = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyTotal = DailyProgress::whereHas('projectItem', function ($query) use ($project) {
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

    private function getRecentProgress(Project $project)
    {
        return DailyProgress::whereHas('projectItem', function ($query) use ($project) {
            $query->where('project_id', $project->id);
        })
            ->with(['employee', 'projectItem.workItem.category'])
            ->orderBy('progress_date', 'desc')
            ->take(10)
            ->get()
            ->filter(function ($progress) {
                // تصفية السجلات التي ليس لها employee أو projectItem
                return $progress->employee && $progress->projectItem && $progress->projectItem->workItem;
            })
            ->groupBy('progress_date')
            ->take(5);
    }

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

    private function getAverageDailyProgress(Project $project)
    {
        $totalDays = Carbon::parse($project->start_date)->diffInDays(Carbon::today());
        if ($totalDays == 0) return 0;

        return $project->items->sum('completed_quantity') / $totalDays;
    }

    /**
     * Save project as template
     */
    public function saveAsTemplate(Request $request, Project $project)
    {
        try {
            \Log::info('=== SAVE AS TEMPLATE STARTED ===', [
                'user_id' => Auth::id(),
                'user_email' => Auth::user()->email ?? 'unknown',
                'project_id' => $project->id,
                'project_name' => $project->name,
                'request_method' => $request->method(),
                'request_url' => $request->fullUrl(),
                'request_data' => $request->all(),
                'user_permissions' => Auth::user()->getAllPermissions()->pluck('name')->toArray()
            ]);

            // Temporarily disabled permission check for testing
            /*
            if (!Auth::user()->can('projects-save-as-template')) {
                \Log::error('Permission denied for save-as-template', [
                    'user_id' => Auth::id(),
                    'required_permission' => 'projects-save-as-template'
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بحفظ المشاريع كقوالب'
                ], 403);
            }
            */

            \Log::info('Permission check bypassed for testing');

            $validated = $request->validate([
                'template_name' => 'required|string|max:255',
                'template_description' => 'nullable|string',
            ]);

            \Log::info('Validation passed', $validated);

            $template = null;

            DB::transaction(function () use ($validated, $project, &$template) {
                \Log::info('Starting database transaction');

                // Create template
                $template = ProjectTemplate::create([
                    'name' => $validated['template_name'],
                    'description' => $validated['template_description'],
                    'status' => $project->status ?? 'active',
                    'project_type_id' => $project->project_type_id,
                    'working_days' => $project->working_days ?? 6,
                    'daily_work_hours' => $project->daily_work_hours ?? 8,
                    'weekly_holidays' => $project->weekly_holidays ?? '5,6',
                    'working_zone' => $project->working_zone,
                ]);

                \Log::info('Template created successfully', [
                    'template_id' => $template->id,
                    'template_name' => $template->name
                ]);

                // Load project items with their relationships
                $projectItems = $project->items()->orderBy('item_order')->get();

                \Log::info('Project items loaded', [
                    'count' => $projectItems->count(),
                    'items' => $projectItems->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'work_item_id' => $item->work_item_id,
                            'total_quantity' => $item->total_quantity
                        ];
                    })->toArray()
                ]);

                if ($projectItems->count() === 0) {
                    \Log::warning('No project items found to copy to template');
                    return;
                }

                // Create a mapping of project_item_id to work_item_id for predecessor conversion
                $itemMapping = [];
                foreach ($projectItems as $item) {
                    $itemMapping[$item->id] = $item->work_item_id;
                }

                \Log::info('Item mapping created', $itemMapping);

                // First pass: Create all template items without predecessors
                $templateItemMapping = []; // Maps work_item_id to template_item_id
                foreach ($projectItems as $index => $projectItem) {
                    \Log::info("Processing project item {$index}", [
                        'project_item_id' => $projectItem->id,
                        'work_item_id' => $projectItem->work_item_id,
                        'predecessor' => $projectItem->predecessor
                    ]);

                    $templateItemData = [
                        'work_item_id' => $projectItem->work_item_id,
                        'default_quantity' => $projectItem->total_quantity ?? 0,
                        'estimated_daily_qty' => $projectItem->estimated_daily_qty ?? 0,
                        'duration' => $projectItem->duration ?? 0,
                        'dependency_type' => $projectItem->dependency_type ?? 'end_to_start',
                        'lag' => $projectItem->lag ?? 0,
                        'notes' => $projectItem->notes,
                        'item_order' => $projectItem->item_order ?? $index,
                    ];

                    \Log::info("Creating template item with data", $templateItemData);

                    $templateItem = $template->items()->create($templateItemData);
                    $templateItemMapping[$projectItem->work_item_id] = $templateItem->id;

                    \Log::info("Template item created", [
                        'template_item_id' => $templateItem->id
                    ]);
                }

                // Second pass: Update predecessors using work_item_id (not template_item_id)
                foreach ($projectItems as $projectItem) {
                    if ($projectItem->predecessor && isset($itemMapping[$projectItem->predecessor])) {
                        $predecessorWorkItemId = $itemMapping[$projectItem->predecessor];
                        $currentTemplateItemId = $templateItemMapping[$projectItem->work_item_id];

                        \Log::info("Updating predecessor", [
                            'current_template_item_id' => $currentTemplateItemId,
                            'predecessor_work_item_id' => $predecessorWorkItemId,
                            'original_predecessor_project_item_id' => $projectItem->predecessor
                        ]);

                        // Store work_item_id as predecessor (not template_item_id)
                        TemplateItem::where('id', $currentTemplateItemId)
                            ->update(['predecessor' => $predecessorWorkItemId]);
                    }
                }

                \Log::info('All template items created successfully');
            });

            \Log::info('=== SAVE AS TEMPLATE COMPLETED SUCCESSFULLY ===', [
                'template_id' => $template->id ?? 'unknown'
            ]);

            // Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حفظ القالب بنجاح',
                    'template_id' => $template->id,
                    'redirect_url' => route('project-templates.index')
                ]);
            }

            return redirect()
                ->route('project-templates.index')
                ->with('success', 'تم إنشاء القالب بنجاح');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed in save as template', [
                'errors' => $e->errors(),
                'project_id' => $project->id
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صحيحة',
                    'errors' => $e->errors()
                ], 422);
            }

            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('=== SAVE AS TEMPLATE FAILED ===', [
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'project_id' => $project->id,
                'user_id' => Auth::id()
            ]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'حدث خطأ أثناء حفظ القالب: ' . $e->getMessage()
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء حفظ القالب: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function copy(Request $request, Project $project)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255'
            ]);

            // Load relationships
            $project->load(['items', 'employees']);

            $newProject = DB::transaction(function () use ($validated, $project) {
                // Copy project
                $newProject = Project::create([
                    'name' => $validated['name'],
                    'description' => $project->description,
                    'client_id' => $project->client_id,
                    'status' => 'pending',
                    'project_type_id' => $project->project_type_id,
                    'start_date' => $project->start_date,
                    'end_date' => $project->end_date,
                    'working_days' => $project->working_days ?? 6,
                    'daily_work_hours' => $project->daily_work_hours ?? 8,
                    'weekly_holidays' => $project->weekly_holidays ?? '',
                    'working_zone' => $project->working_zone,
                    'is_draft' => true
                ]);

                // Copy project items if they exist
                if ($project->items && $project->items->count() > 0) {
                    foreach ($project->items as $item) {
                        $newProject->items()->create([
                            'work_item_id' => $item->work_item_id,
                            'total_quantity' => $item->total_quantity ?? 0,
                            'estimated_daily_qty' => $item->estimated_daily_qty ?? 0,
                            'completed_quantity' => 0,
                            'remaining_quantity' => $item->total_quantity ?? 0,
                            'predecessor' => $item->predecessor,
                            'dependency_type' => $item->dependency_type ?? 'end_to_start',
                            'lag' => $item->lag ?? 0,
                            'notes' => $item->notes,
                            'item_order' => $item->item_order ?? 0,
                            'start_date' => $item->start_date,
                            'end_date' => $item->end_date,
                            'planned_end_date' => $item->planned_end_date
                        ]);
                    }
                }

                // Copy employees if they exist
                if ($project->employees && $project->employees->count() > 0) {
                    $newProject->employees()->sync($project->employees->pluck('id'));
                }

                return $newProject;
            });

            return response()->json([
                'success' => true,
                'message' => 'تم نسخ المشروع بنجاح',
                'project_id' => $newProject->id,
                'redirect_url' => route('projects.drafts')
            ]);
        } catch (\Exception $e) {
            \Log::error('Error copying project: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء نسخ المشروع: ' . $e->getMessage()
            ], 500);
        }
    }
}
