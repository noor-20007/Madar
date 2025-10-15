<?php

require_once 'vendor/autoload.php';

use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use App\Models\WorkItem;

// تحميل Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== تتبع مشكلة المهام السابقة ===\n\n";

// البحث عن آخر قالب تم إنشاؤه
$template = ProjectTemplate::with(['items.workItem', 'items.predecessorWorkItem'])
    ->orderBy('id', 'desc')
    ->first();

if (!$template) {
    echo "لا توجد قوالب في قاعدة البيانات\n";
    exit;
}

echo "القالب: {$template->name} (ID: {$template->id})\n";
echo "عدد البنود: " . $template->items->count() . "\n\n";

foreach ($template->items as $index => $item) {
    echo "البند " . ($index + 1) . ":\n";
    echo "  - ID: {$item->id}\n";
    echo "  - Work Item ID: {$item->work_item_id}\n";
    echo "  - اسم البند: " . ($item->workItem->name ?? 'غير محدد') . "\n";
    echo "  - المهمة السابقة (predecessor): " . ($item->predecessor ?? 'لا يوجد') . "\n";
    
    if ($item->predecessor) {
        echo "  - البحث عن المهمة السابقة...\n";
        
        // البحث باستخدام العلاقة الجديدة
        $predecessorWorkItem = $item->predecessorWorkItem;
        if ($predecessorWorkItem) {
            echo "  - تم العثور على المهمة السابقة: {$predecessorWorkItem->name}\n";
        } else {
            echo "  - لم يتم العثور على المهمة السابقة!\n";
            
            // البحث اليدوي
            $manualSearch = WorkItem::find($item->predecessor);
            if ($manualSearch) {
                echo "  - البحث اليدوي نجح: {$manualSearch->name}\n";
            } else {
                echo "  - البحث اليدوي فشل أيضاً\n";
            }
        }
    }
    echo "\n";
}

echo "=== انتهى التتبع ===\n";