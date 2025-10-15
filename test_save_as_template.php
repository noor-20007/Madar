<?php

require_once 'vendor/autoload.php';

use App\Models\Project;
use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use Illuminate\Support\Facades\DB;

// تحميل Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== اختبار حفظ المشروع كقالب ===\n\n";

$project = Project::with(['items.workItem'])->find(21);

if (!$project) {
    echo "لم يتم العثور على المشروع\n";
    exit;
}

echo "المشروع الأصلي: {$project->name}\n";
echo "عدد البنود: " . $project->items->count() . "\n\n";

// محاكاة عملية حفظ القالب
DB::transaction(function () use ($project) {
    // إنشاء القالب
    $template = ProjectTemplate::create([
        'name' => 'قالب تجريبي - ' . now()->format('H:i:s'),
        'description' => 'قالب تجريبي لاختبار المهام السابقة',
        'status' => 'active',
        'project_type_id' => $project->project_type_id,
        'working_days' => $project->working_days ?? 6,
        'daily_work_hours' => $project->daily_work_hours ?? 8,
        'weekly_holidays' => $project->weekly_holidays ?? '5,6',
        'working_zone' => $project->working_zone,
    ]);

    echo "تم إنشاء القالب: {$template->name} (ID: {$template->id})\n\n";

    // تحميل بنود المشروع
    $projectItems = $project->items()->orderBy('item_order')->get();
    
    // إنشاء mapping للتحويل من project_item_id إلى work_item_id
    $itemMapping = [];
    foreach ($projectItems as $item) {
        $itemMapping[$item->id] = $item->work_item_id;
    }

    echo "Item Mapping:\n";
    foreach ($itemMapping as $projectItemId => $workItemId) {
        echo "  Project Item {$projectItemId} -> Work Item {$workItemId}\n";
    }
    echo "\n";

    // المرحلة الأولى: إنشاء البنود بدون predecessors
    $templateItemMapping = [];
    foreach ($projectItems as $index => $projectItem) {
        echo "إنشاء البند {$index + 1}:\n";
        echo "  - Project Item ID: {$projectItem->id}\n";
        echo "  - Work Item ID: {$projectItem->work_item_id}\n";
        echo "  - Predecessor (original): " . ($projectItem->predecessor ?? 'لا يوجد') . "\n";

        $templateItem = $template->items()->create([
            'work_item_id' => $projectItem->work_item_id,
            'default_quantity' => $projectItem->total_quantity ?? 0,
            'estimated_daily_qty' => $projectItem->estimated_daily_qty ?? 0,
            'duration' => $projectItem->duration ?? 0,
            'predecessor' => null, // سيتم تحديثه في المرحلة الثانية
            'dependency_type' => $projectItem->dependency_type ?? 'end_to_start',
            'lag' => $projectItem->lag ?? 0,
            'notes' => $projectItem->notes,
            'item_order' => $projectItem->item_order ?? $index,
        ]);
        
        $templateItemMapping[$projectItem->work_item_id] = $templateItem->id;
        echo "  - Template Item ID: {$templateItem->id}\n\n";
    }

    // المرحلة الثانية: تحديث predecessors
    echo "تحديث المهام السابقة:\n";
    foreach ($projectItems as $projectItem) {
        if ($projectItem->predecessor && isset($itemMapping[$projectItem->predecessor])) {
            $predecessorWorkItemId = $itemMapping[$projectItem->predecessor];
            $currentTemplateItemId = $templateItemMapping[$projectItem->work_item_id];
            
            echo "  - البند {$projectItem->workItem->name}:\n";
            echo "    Original predecessor project_item_id: {$projectItem->predecessor}\n";
            echo "    Converted to work_item_id: {$predecessorWorkItemId}\n";
            echo "    Template item ID: {$currentTemplateItemId}\n";
            
            // تحديث predecessor بـ work_item_id
            TemplateItem::where('id', $currentTemplateItemId)
                ->update(['predecessor' => $predecessorWorkItemId]);
                
            echo "    تم التحديث!\n\n";
        }
    }

    echo "تم إنشاء القالب بنجاح!\n";
    echo "Template ID: {$template->id}\n";
});

echo "\n=== انتهى الاختبار ===\n";