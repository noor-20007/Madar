<?php

/**
 * Script لإصلاح مشاكل الـ predecessors في الـ templates
 * يمكن تشغيله من command line: php fix_template_predecessors.php
 */

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Console\Kernel;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\ProjectTemplate;
use App\Models\TemplateItem;
use App\Models\WorkItem;
use Illuminate\Support\Facades\DB;

echo "🔍 فحص وإصلاح مشاكل الـ predecessors في الـ templates...\n\n";

$templates = ProjectTemplate::with('items.workItem')->get();

echo "📊 تم العثور على " . $templates->count() . " قالب\n\n";

foreach ($templates as $template) {
    echo "📋 فحص القالب: {$template->name} (ID: {$template->id})\n";
    
    $items = $template->items;
    $itemsWithPredecessors = $items->where('predecessor', '!=', null);
    
    echo "   - إجمالي العناصر: " . $items->count() . "\n";
    echo "   - عناصر لها predecessors: " . $itemsWithPredecessors->count() . "\n";
    
    if ($itemsWithPredecessors->count() > 0) {
        echo "   🔍 فحص الـ predecessors:\n";
        
        foreach ($itemsWithPredecessors as $item) {
            $predecessorId = $item->predecessor;
            
            // البحث عن الـ predecessor في نفس الـ template
            $predecessorInTemplate = $items->where('work_item_id', $predecessorId)->first();
            
            if ($predecessorInTemplate) {
                echo "   ✅ العنصر '{$item->workItem->name}' له predecessor صحيح: '{$predecessorInTemplate->workItem->name}'\n";
            } else {
                // البحث في WorkItems مباشرة
                $workItem = WorkItem::find($predecessorId);
                
                if ($workItem) {
                    echo "   ⚠️  العنصر '{$item->workItem->name}' له predecessor خارج القالب: '{$workItem->name}' (ID: {$predecessorId})\n";
                    
                    // محاولة العثور على عنصر مشابه في القالب
                    $similarItem = $items->where('workItem.name', $workItem->name)->first();
                    
                    if ($similarItem) {
                        echo "      🔧 تم العثور على عنصر مشابه في القالب: '{$similarItem->workItem->name}' (Work Item ID: {$similarItem->work_item_id})\n";
                        echo "      💡 يمكن تحديث الـ predecessor من {$predecessorId} إلى {$similarItem->work_item_id}\n";
                        
                        // اسأل المستخدم إذا كان يريد الإصلاح
                        echo "      ❓ هل تريد إصلاح هذا الـ predecessor؟ (y/n): ";
                        $handle = fopen("php://stdin", "r");
                        $line = fgets($handle);
                        fclose($handle);
                        
                        if (trim($line) === 'y' || trim($line) === 'Y') {
                            $item->update(['predecessor' => $similarItem->work_item_id]);
                            echo "      ✅ تم إصلاح الـ predecessor بنجاح!\n";
                        } else {
                            echo "      ⏭️  تم تخطي الإصلاح\n";
                        }
                    } else {
                        echo "      ❌ لم يتم العثور على عنصر مشابه في القالب\n";
                    }
                } else {
                    echo "   ❌ العنصر '{$item->workItem->name}' له predecessor غير موجود: ID {$predecessorId}\n";
                    
                    echo "      ❓ هل تريد حذف هذا الـ predecessor غير الصحيح؟ (y/n): ";
                    $handle = fopen("php://stdin", "r");
                    $line = fgets($handle);
                    fclose($handle);
                    
                    if (trim($line) === 'y' || trim($line) === 'Y') {
                        $item->update(['predecessor' => null]);
                        echo "      ✅ تم حذف الـ predecessor غير الصحيح!\n";
                    } else {
                        echo "      ⏭️  تم تخطي الحذف\n";
                    }
                }
            }
        }
    }
    
    echo "\n";
}

echo "🎉 انتهى فحص جميع القوالب!\n";

// إحصائيات نهائية
$totalTemplates = $templates->count();
$totalItems = $templates->sum(function($template) {
    return $template->items->count();
});
$totalItemsWithPredecessors = $templates->sum(function($template) {
    return $template->items->where('predecessor', '!=', null)->count();
});

echo "\n📊 الإحصائيات النهائية:\n";
echo "   - إجمالي القوالب: {$totalTemplates}\n";
echo "   - إجمالي العناصر: {$totalItems}\n";
echo "   - عناصر لها predecessors: {$totalItemsWithPredecessors}\n";

echo "\n✨ تم الانتهاء من عملية الفحص والإصلاح!\n";