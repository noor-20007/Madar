<?php

namespace App\Http\Controllers;

use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WorkItem;
use App\Models\WorkItemCategory;
use App\Models\ProjectType;
use Illuminate\Support\Facades\Log;

class ProjectTemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:project-templates-list')->only('index');
        $this->middleware('can:project-templates-create')->only(['create', 'store']);
        $this->middleware('can:project-templates-edit')->only(['edit', 'update']);
        $this->middleware('can:project-templates-delete')->only('destroy');
        $this->middleware('can:project-templates-view')->only(['show', 'debugPredecessors']);
    }

    public function index()
    {
        $templates = ProjectTemplate::withCount('items')
            ->orderBy('id','desc')
            ->paginate(15);

        return view('project_templates.index', compact('templates'));
    }

    public function create()
    {
        $categories = WorkItemCategory::with(['workItems' => function($query) {
            $query->orderBy('order');
        }])->get();

        $projectTypes = ProjectType::all();
        $workItems = WorkItem::with('category')->orderBy('order')->get();

        return view('project_templates.create', compact('categories', 'projectTypes', 'workItems'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status' => ['nullable','string'],
            'project_type_id' => ['nullable','exists:project_types,id'],
            'items' => ['required','array','min:1'],
            'items.*.work_item_id' => ['required','exists:work_items,id'],
            'items.*.default_quantity' => ['required','numeric','min:0'],
            'items.*.estimated_daily_qty' => ['nullable','numeric','min:0'],
            'items.*.duration' => ['nullable','integer','min:0'],
            'items.*.predecessor' => ['nullable','string'],
            'items.*.dependency_type' => ['nullable','string'],
            'items.*.lag' => ['nullable','integer'],
            'items.*.notes' => ['nullable','string'],
            'items.*.item_order' => ['required','integer'],
        ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ], 500);
            }
            throw $e;
        }

        DB::transaction(function () use ($validated) {
            $template = ProjectTemplate::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? 'active',
                'project_type_id' => $validated['project_type_id'] ?? null,
            ]);

            // Create mapping of work_item_id to template_item_id
            $workItemToTemplateItemMap = [];
            
            // First pass: Create items without predecessors
            foreach ($validated['items'] as $item) {
                $templateItem = $template->items()->create([
                    'work_item_id' => $item['work_item_id'],
                    'default_quantity' => $item['default_quantity'] ?? 1,
                    'estimated_daily_qty' => $item['estimated_daily_qty'] ?? 0,
                    'duration' => $item['duration'] ?? 0,
                    'predecessor' => null, // Will be set in second pass
                    'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                    'lag' => $item['lag'] ?? 0,
                    'notes' => $item['notes'] ?? null,
                    'item_order' => $item['item_order'] ?? 0,
                ]);
                $workItemToTemplateItemMap[$item['work_item_id']] = $templateItem->id;
            }
            
            // Second pass: Update predecessors using work_item_id (not template_item_id)
            foreach ($validated['items'] as $item) {
                if (!empty($item['predecessor']) && isset($workItemToTemplateItemMap[$item['work_item_id']])) {
                    $currentTemplateItemId = $workItemToTemplateItemMap[$item['work_item_id']];
                    
                    // Store work_item_id as predecessor (not template_item_id)
                    TemplateItem::where('id', $currentTemplateItemId)
                        ->update(['predecessor' => $item['predecessor']]);
                }
            }
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء القالب بنجاح.'
            ]);
        }
        
        return redirect()
            ->route('project-templates.index')
            ->with('success', 'تم إنشاء القالب بنجاح.');
    }

public function show(ProjectTemplate $project_template)
{
    $project_template->load([
        'items' => function($query) {
            $query->orderBy('item_order', 'asc');
        },
        'items.workItem.category',
        'projectType',
        'items.predecessorWorkItem'
    ]);

    return view('project_templates.show', compact('project_template'));
}

    public function edit(ProjectTemplate $project_template)
    {
        $project_template->load(['items.workItem.category', 'projectType']);

        $categories = WorkItemCategory::with(['workItems' => function($query) {
            $query->orderBy('order');
        }])->get();

        $projectTypes = ProjectType::all();
        $workItems = WorkItem::with('category')->orderBy('order')->get();

        return view('project_templates.edit', compact('project_template', 'categories', 'projectTypes', 'workItems'));
    }

    public function update(Request $request, ProjectTemplate $project_template)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'status' => ['nullable','string'],
            'project_type_id' => ['nullable','exists:project_types,id'],
            'items' => ['required','array','min:1'],
            'items.*.id' => ['nullable','integer','exists:template_items,id'],
            'items.*.work_item_id' => ['required','exists:work_items,id'],
            'items.*.default_quantity' => ['required','numeric','min:0'],
            'items.*.estimated_daily_qty' => ['nullable','numeric','min:0'],
            'items.*.duration' => ['nullable','integer','min:0'],
            'items.*.predecessor' => ['nullable','string'],
            'items.*.dependency_type' => ['nullable','string'],
            'items.*.lag' => ['nullable','integer'],
            'items.*.notes' => ['nullable','string'],
            'items.*.item_order' => ['nullable','integer'],
        ]);

        DB::transaction(function () use ($validated, $project_template) {
            // تحديث بيانات القالب الأساسية
            $project_template->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? 'active',
                'project_type_id' => $validated['project_type_id'] ?? null,
                'working_days' => $validated['working_days'] ?? 5,
                'daily_work_hours' => $validated['daily_work_hours'] ?? 8,
                'weekly_holidays' => $validated['weekly_holidays'] ?? '5,6',
            ]);

            // Create mapping of work_item_id to template_item_id for existing items
            $workItemToTemplateItemMap = [];
            
            $keptIds = [];
            // First pass: Create/update items without predecessors
            foreach ($validated['items'] as $itemKey => $item) {
                if (!empty($item['id'])) {
                    // تحديث البنود الموجودة
                    $templateItem = TemplateItem::where('id', $item['id'])
                        ->where('project_template_id', $project_template->id)
                        ->firstOrFail();

                    $templateItem->update([
                        'work_item_id' => $item['work_item_id'],
                        'default_quantity' => $item['default_quantity'] ?? 1,
                        'estimated_daily_qty' => $item['estimated_daily_qty'] ?? 0,
                        'duration' => $item['duration'] ?? 0,
                        'predecessor' => null, // Will be set in second pass
                        'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                        'lag' => $item['lag'] ?? 0,
                        'notes' => $item['notes'] ?? null,
                        'item_order' => $item['item_order'] ?? 0,
                    ]);
                    $keptIds[] = $templateItem->id;
                    $workItemToTemplateItemMap[$item['work_item_id']] = $templateItem->id;
                } else {
                    // إضافة بنود جديدة
                    $templateItem = $project_template->items()->create([
                        'work_item_id' => $item['work_item_id'],
                        'default_quantity' => $item['default_quantity'] ?? 1,
                        'estimated_daily_qty' => $item['estimated_daily_qty'] ?? 0,
                        'duration' => $item['duration'] ?? 0,
                        'predecessor' => null, // Will be set in second pass
                        'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                        'lag' => $item['lag'] ?? 0,
                        'notes' => $item['notes'] ?? null,
                        'item_order' => $item['item_order'] ?? 0,
                    ]);
                    $keptIds[] = $templateItem->id;
                    $workItemToTemplateItemMap[$item['work_item_id']] = $templateItem->id;
                }
            }

            // Second pass: Update predecessors using work_item_id (not template_item_id)
            foreach ($validated['items'] as $item) {
                if (!empty($item['predecessor']) && isset($workItemToTemplateItemMap[$item['work_item_id']])) {
                    $currentTemplateItemId = $workItemToTemplateItemMap[$item['work_item_id']];
                    
                    // Store work_item_id as predecessor (not template_item_id)
                    TemplateItem::where('id', $currentTemplateItemId)
                        ->update(['predecessor' => $item['predecessor']]);
                }
            }

            // حذف البنود التي لم تعد موجودة
            TemplateItem::where('project_template_id', $project_template->id)
                ->when(count($keptIds) > 0, function($query) use ($keptIds) {
                    return $query->whereNotIn('id', $keptIds);
                })
                ->delete();
        });

        return redirect()
            ->route('project-templates.index')
            ->with('success', 'تم تحديث القالب بنجاح.');
    }

    public function destroy(ProjectTemplate $project_template)
    {
        $project_template->delete();

        return redirect()
            ->route('project-templates.index')
            ->with('success', 'تم حذف القالب بنجاح.');
    }
    
    /**
     * Debug and fix predecessor issues in templates
     */
    public function debugPredecessors(ProjectTemplate $project_template)
    {
        $items = $project_template->items()->with('workItem')->get();
        $debug = [];
        
        foreach ($items as $item) {
            $predecessorInfo = null;
            
            if ($item->predecessor) {
                // البحث عن الـ predecessor في نفس الـ template
                $predecessorItem = $items->where('work_item_id', $item->predecessor)->first();
                
                if ($predecessorItem) {
                    $predecessorInfo = [
                        'found_in_template' => true,
                        'predecessor_name' => $predecessorItem->workItem->name ?? 'Unknown',
                        'predecessor_work_item_id' => $predecessorItem->work_item_id
                    ];
                } else {
                    // البحث في WorkItems مباشرة
                    $workItem = \App\Models\WorkItem::find($item->predecessor);
                    $predecessorInfo = [
                        'found_in_template' => false,
                        'predecessor_name' => $workItem->name ?? 'Not Found',
                        'predecessor_work_item_id' => $item->predecessor,
                        'exists_in_work_items' => $workItem ? true : false
                    ];
                }
            }
            
            $debug[] = [
                'template_item_id' => $item->id,
                'work_item_id' => $item->work_item_id,
                'work_item_name' => $item->workItem->name ?? 'Unknown',
                'predecessor' => $item->predecessor,
                'predecessor_info' => $predecessorInfo
            ];
        }
        
        return response()->json([
            'template_id' => $project_template->id,
            'template_name' => $project_template->name,
            'total_items' => $items->count(),
            'items_with_predecessors' => $items->where('predecessor', '!=', null)->count(),
            'debug_info' => $debug
        ]);
    }

    public function items(ProjectTemplate $project_template)
    {
        $items = $project_template->items()
            ->with('workItem')
            ->orderBy('item_order')
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'work_item_id' => $item->work_item_id,
                    'work_item_name' => $item->workItem->name,
                    'default_quantity' => $item->default_quantity,
                    'estimated_daily_qty' => $item->estimated_daily_qty,
                    'duration' => $item->duration,
                    'predecessor' => $item->predecessor,
                    'dependency_type' => $item->dependency_type,
                    'lag' => $item->lag,
                    'notes' => $item->notes,
                    'item_order' => $item->item_order,
                ];
            });

        return response()->json($items);
    }

    public function getTemplateData(ProjectTemplate $project_template)
    {
        $templateItems = $project_template->items()
            ->with('workItem.category')
            ->orderBy('item_order')
            ->get();

        $templateData = $templateItems
            ->groupBy('workItem.category.name')
            ->map(function($items, $categoryName) use ($templateItems) {
                return [
                    'category_name' => $categoryName,
                    'items' => $items->map(function($item) use ($templateItems) {
                        $predecessor = $item->predecessor;
                        $predecessorName = null;
                        
                        // البحث عن اسم الـ predecessor
                        if ($predecessor) {
                            $predecessorItem = $templateItems->where('work_item_id', $predecessor)->first();
                            if ($predecessorItem && $predecessorItem->workItem) {
                                $predecessorName = $predecessorItem->workItem->name;
                            } else {
                                // البحث مباشرة في WorkItem
                                $workItem = \App\Models\WorkItem::find($predecessor);
                                $predecessorName = $workItem ? $workItem->name : null;
                            }
                        }
                        
                        return [
                            'work_item_id' => $item->work_item_id,
                            'name' => $item->workItem->name,
                            'default_quantity' => $item->default_quantity,
                            'estimated_daily_qty' => $item->estimated_daily_qty,
                            'duration' => $item->duration,
                            'predecessor' => $predecessor,
                            'predecessor_name' => $predecessorName,
                            'dependency_type' => $item->dependency_type,
                            'lag' => $item->lag,
                            'notes' => $item->notes,
                            'item_order' => $item->item_order,
                        ];
                    })
                ];
            })->values();

        return response()->json([
            'template_name' => $project_template->name,
            'status' => $project_template->status,
            'project_type_id' => $project_template->project_type_id,
            'working_days' => $project_template->working_days,
            'daily_work_hours' => $project_template->daily_work_hours,
            'weekly_holidays' => $project_template->weekly_holidays,
            'working_zone' => $project_template->working_zone,
            'categories' => $templateData
        ]);
    }

    public function storeFromProject(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = \App\Models\Project::with('items.workItem')->findOrFail($validated['project_id']);

        $template = null;
        DB::transaction(function () use ($validated, $project, &$template) {
            $template = ProjectTemplate::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'status' => 'active',
                'project_type_id' => $project->project_type_id,
                'working_days' => $project->working_days,
                'daily_work_hours' => $project->daily_work_hours,
                'weekly_holidays' => $project->weekly_holidays,
                'working_zone' => $project->working_zone,
            ]);

            // Create mappings for predecessor conversion
            $itemMapping = []; // project_item_id => work_item_id
            $workItemMapping = []; // work_item_id => project_item_id
            
            foreach ($project->items as $item) {
                $itemMapping[$item->id] = $item->work_item_id;
                $workItemMapping[$item->work_item_id] = $item->id;
            }
            
            \Log::info('Project item mappings created', [
                'project_id' => $project->id,
                'total_items' => count($itemMapping),
                'item_mapping' => $itemMapping
            ]);

            // First pass: Create all template items without predecessors
            $templateItemMapping = []; // Maps work_item_id to template_item_id
            foreach ($project->items as $item) {
                $templateItem = $template->items()->create([
                    'work_item_id' => $item->work_item_id,
                    'default_quantity' => $item->total_quantity,
                    'estimated_daily_qty' => $item->estimated_daily_qty,
                    'duration' => $item->duration,
                    'predecessor' => null, // Will be set in second pass
                    'dependency_type' => $item->dependency_type,
                    'lag' => $item->lag,
                    'notes' => $item->notes,
                    'item_order' => $item->item_order,
                ]);
                $templateItemMapping[$item->work_item_id] = $templateItem->id;
            }

            // Second pass: Update predecessors using work_item_id (not template_item_id)
            foreach ($project->items as $item) {
                if ($item->predecessor) {
                    $currentTemplateItemId = $templateItemMapping[$item->work_item_id];
                    
                    // Get predecessor work_item_id from project item mapping
                    if (isset($itemMapping[$item->predecessor])) {
                        $predecessorWorkItemId = $itemMapping[$item->predecessor];
                        
                        // Verify that the predecessor work item exists in the template
                        if (isset($templateItemMapping[$predecessorWorkItemId])) {
                            // Store work_item_id as predecessor
                            TemplateItem::where('id', $currentTemplateItemId)
                                ->update(['predecessor' => $predecessorWorkItemId]);
                            
                            \Log::info('Template predecessor set successfully', [
                                'current_work_item_id' => $item->work_item_id,
                                'predecessor_work_item_id' => $predecessorWorkItemId,
                                'project_predecessor_id' => $item->predecessor
                            ]);
                        } else {
                            \Log::warning('Predecessor work item not in template', [
                                'current_work_item_id' => $item->work_item_id,
                                'predecessor_work_item_id' => $predecessorWorkItemId
                            ]);
                        }
                    } else {
                        \Log::warning('Predecessor project item not found', [
                            'current_work_item_id' => $item->work_item_id,
                            'predecessor_project_item_id' => $item->predecessor
                        ]);
                    }
                }
            }
        });

        $createdTemplate = ProjectTemplate::with('items')->find($template->id);
        $itemsWithPredecessors = $createdTemplate->items->where('predecessor', '!=', null)->count();
        
        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء القالب بنجاح',
            'debug' => [
                'template_id' => $template->id,
                'total_items' => $createdTemplate->items->count(),
                'items_with_predecessors' => $itemsWithPredecessors
            ]
        ]);
    }
}
