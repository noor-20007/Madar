<?php

namespace App\Http\Controllers;

use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WorkItem;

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
    $workItems = WorkItem::all(); // البنود الأصلية
    return view('project_templates.create', compact('workItems'));
}
 public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'items' => ['required','array','min:1'],
        'items.*.work_item_id' => ['required','exists:work_items,id'],
        'items.*.default_quantity' => ['nullable','numeric','min:0'],
    ], [], [
        'name' => 'نوع المشروع',
        'items' => 'البنود',
        'items.*.work_item_id' => 'البند',
        'items.*.default_quantity' => 'الكمية الافتراضية',
    ]);

    DB::transaction(function () use ($validated) {
        $template = ProjectTemplate::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        foreach ($validated['items'] as $item) {
            $template->items()->create([
                'work_item_id' => $item['work_item_id'],
                'default_quantity' => $item['default_quantity'] ?? 1,
            ]);
        }
    });

    return redirect()
        ->route('project-templates.index')
        ->with('status', 'تم إنشاء القالب والبنود بنجاح.');
}


    public function show(ProjectTemplate $project_template)
    {
        $project_template->load('items');
        return view('project_templates.show', compact('project_template'));
    }
public function edit(ProjectTemplate $project_template)
{
    // تحميل العناصر المرتبطة
    $project_template->load('items');

    // تجهيز البيانات للـ JavaScript
    $initialItems = $project_template->items->map(function ($item) {
        return [
            'id' => $item->id,
            'work_item_id' => $item->work_item_id,
            'default_quantity' => $item->default_quantity,
        ];
    });

    // هنا نجيب كل الـ WorkItems علشان نعرضها في الـ select
    $workItems = WorkItem::all();

    return view('project_templates.edit', [
        'project_template' => $project_template,
        'initialItems' => $initialItems->toJson(),
        'workItems' => $workItems,   // 👈 مهم عشان يتبعت للـ Blade
    ]);
}


 public function update(Request $request, ProjectTemplate $project_template)
{
    $validated = $request->validate([
        'name' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'items' => ['required','array','min:1'],
        'items.*.id' => ['nullable','integer','exists:template_items,id'],
        'items.*.work_item_id' => ['required','exists:work_items,id'],
        'items.*.default_quantity' => ['nullable','numeric','min:0'],
    ], [], [
        'name' => 'نوع المشروع',
        'items' => 'البنود',
        'items.*.work_item_id' => 'البند',
        'items.*.default_quantity' => 'الكمية الافتراضية',
    ]);

    DB::transaction(function () use ($validated, $project_template) {
        $project_template->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        $keptIds = [];
        foreach ($validated['items'] as $item) {
            if (!empty($item['id'])) {
                $ti = TemplateItem::where('id', $item['id'])
                    ->where('project_template_id', $project_template->id)
                    ->firstOrFail();

                $ti->update([
                    'work_item_id' => $item['work_item_id'],
                    'default_quantity' => $item['default_quantity'] ?? 1,
                ]);
                $keptIds[] = $ti->id;
            } else {
                $ti = $project_template->items()->create([
                    'work_item_id' => $item['work_item_id'],
                    'default_quantity' => $item['default_quantity'] ?? 1,
                ]);
                $keptIds[] = $ti->id;
            }
        }

        TemplateItem::where('project_template_id', $project_template->id)
            ->when(count($keptIds) > 0, fn($q) => $q->whereNotIn('id', $keptIds))
            ->delete();
    });

    return redirect()
        ->route('project-templates.index')
        ->with('status', 'تم تحديث القالب والبنود بنجاح.');
}

    public function destroy(ProjectTemplate $project_template)
    {
        $project_template->delete();

        return redirect()
            ->route('project-templates.index')
            ->with('status', 'تم حذف القالب بنجاح.');
    }

    /**
     * Endpoint JSON لجلب البنود الخاصة بقالب معيّن
     */
    public function items(ProjectTemplate $project_template)
    {
        $items = $project_template->items()
            ->select('id','name','unit','default_quantity')
            ->orderBy('id')
            ->get();

        return response()->json([
            'template_id' => $project_template->id,
            'template_name' => $project_template->name,
            'items' => $items,
        ]);
    }
}
