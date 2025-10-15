<?php

require_once 'vendor/autoload.php';

use App\Models\Project;
use App\Models\ProjectItem;

// تحميل Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== فحص المهام السابقة في المشاريع ===\n\n";

// البحث عن آخر مشروع
$project = Project::with(['items.workItem'])
    ->orderBy('id', 'desc')
    ->first();

if (!$project) {
    echo "لا توجد مشاريع في قاعدة البيانات\n";
    exit;
}

echo "المشروع: {$project->name} (ID: {$project->id})\n";
echo "عدد البنود: " . $project->items->count() . "\n\n";

foreach ($project->items as $index => $item) {
    echo "البند " . ($index + 1) . ":\n";
    echo "  - ID: {$item->id}\n";
    echo "  - Work Item ID: {$item->work_item_id}\n";
    echo "  - اسم البند: " . ($item->workItem->name ?? 'غير محدد') . "\n";
    echo "  - المهمة السابقة (predecessor): " . ($item->predecessor ?? 'لا يوجد') . "\n";
    echo "\n";
}

echo "=== انتهى الفحص ===\n";