<?php

namespace App\Http\Controllers;

use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WorkItem;
use App\Models\WorkItemCategory;
use App\Models\ProjectType;

class ProjectTemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:project-templates-list')->only('index');
        $this->middleware('can:project-templates-create')->only(['create', 'store']);
        $this->middleware('can:project-templates-edit')->only(['edit', 'update']);
        $this->middleware('can:project-templates-delete')->only('destroy');
        $this->middleware('can:project-templates-view')->only('show');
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

            foreach ($validated['items'] as $item) {
                $template->items()->create([
                    'work_item_id' => $item['work_item_id'],
                    'default_quantity' => $item['default_quantity'] ?? 1,
                    'estimated_daily_qty' => $item['estimated_daily_qty'] ?? 0,
                    'duration' => $item['duration'] ?? 0,
                    'predecessor' => $item['predecessor'] ?? null,
                    'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                    'lag' => $item['lag'] ?? 0,
                    'notes' => $item['notes'] ?? null,
                    'item_order' => $item['item_order'] ?? 0,
                ]);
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
        'items.predecessorItem.workItem'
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

            $keptIds = [];
            foreach ($validated['items'] as $item) {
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
                        'predecessor' => $item['predecessor'] ?? null,
                        'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                        'lag' => $item['lag'] ?? 0,
                        'notes' => $item['notes'] ?? null,
                        'item_order' => $item['item_order'] ?? 0,
                    ]);
                    $keptIds[] = $templateItem->id;
                } else {
                    // إضافة بنود جديدة
                    $templateItem = $project_template->items()->create([
                        'work_item_id' => $item['work_item_id'],
                        'default_quantity' => $item['default_quantity'] ?? 1,
                        'estimated_daily_qty' => $item['estimated_daily_qty'] ?? 0,
                        'duration' => $item['duration'] ?? 0,
                        'predecessor' => $item['predecessor'] ?? null,
                        'dependency_type' => $item['dependency_type'] ?? 'end_to_start',
                        'lag' => $item['lag'] ?? 0,
                        'notes' => $item['notes'] ?? null,
                        'item_order' => $item['item_order'] ?? 0,
                    ]);
                    $keptIds[] = $templateItem->id;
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
        $templateData = $project_template->items()
            ->with('workItem.category')
            ->orderBy('item_order')
            ->get()
            ->groupBy('workItem.category.name')
            ->map(function($items, $categoryName) {
                return [
                    'category_name' => $categoryName,
                    'items' => $items->map(function($item) {
                        return [
                            'work_item_id' => $item->work_item_id,
                            'name' => $item->workItem->name,
                            'default_quantity' => $item->default_quantity,
                            'estimated_daily_qty' => $item->estimated_daily_qty,
                            'duration' => $item->duration,
                            'predecessor' => $item->predecessor,
                            'dependency_type' => $item->dependency_type,
                            'lag' => $item->lag,
                            'notes' => $item->notes,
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
}
