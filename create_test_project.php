<?php

require_once 'vendor/autoload.php';

use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\Client;
use App\Models\WorkItem;

// تحميل Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== إنشاء مشروع تجريبي بمهام سابقة ===\n\n";

// البحث عن عميل
$client = Client::first();
if (!$client) {
    echo "لا يوجد عملاء في قاعدة البيانات\n";
    exit;
}

// البحث عن work items
$workItems = WorkItem::take(3)->get();
if ($workItems->count() < 3) {
    echo "نحتاج على الأقل 3 work items\n";
    exit;
}

// إنشاء المشروع
$project = Project::create([
    'name' => 'مشروع تجريبي بمهام سابقة',
    'description' => 'مشروع لاختبار المهام السابقة',
    'client_id' => $client->id,
    'start_date' => now()->format('Y-m-d'),
    'end_date' => now()->addDays(30)->format('Y-m-d'),
    'status' => 'active',
    'working_zone' => 'منطقة تجريبية',
    'working_days' => 6,
    'daily_work_hours' => 8,
    'is_draft' => false,
]);

echo "تم إنشاء المشروع: {$project->name} (ID: {$project->id})\n";

// إنشاء البنود
$item1 = $project->items()->create([
    'work_item_id' => $workItems[0]->id,
    'total_quantity' => 100,
    'estimated_daily_qty' => 10,
    'completed_quantity' => 0,
    'remaining_quantity' => 100,
    'start_date' => now()->format('Y-m-d'),
    'end_date' => now()->addDays(10)->format('Y-m-d'),
    'predecessor' => null, // البند الأول ليس له مهمة سابقة
    'dependency_type' => 'end_to_start',
    'lag' => 0,
    'item_order' => 0,
]);

$item2 = $project->items()->create([
    'work_item_id' => $workItems[1]->id,
    'total_quantity' => 50,
    'estimated_daily_qty' => 5,
    'completed_quantity' => 0,
    'remaining_quantity' => 50,
    'start_date' => now()->addDays(10)->format('Y-m-d'),
    'end_date' => now()->addDays(20)->format('Y-m-d'),
    'predecessor' => $item1->id, // يعتمد على البند الأول
    'dependency_type' => 'end_to_start',
    'lag' => 0,
    'item_order' => 1,
]);

$item3 = $project->items()->create([
    'work_item_id' => $workItems[2]->id,
    'total_quantity' => 75,
    'estimated_daily_qty' => 7.5,
    'completed_quantity' => 0,
    'remaining_quantity' => 75,
    'start_date' => now()->addDays(20)->format('Y-m-d'),
    'end_date' => now()->addDays(30)->format('Y-m-d'),
    'predecessor' => $item2->id, // يعتمد على البند الثاني
    'dependency_type' => 'end_to_start',
    'lag' => 2, // تأخير يومين
    'item_order' => 2,
]);

echo "تم إنشاء البنود:\n";
echo "  - البند 1: {$workItems[0]->name} (لا يوجد مهمة سابقة)\n";
echo "  - البند 2: {$workItems[1]->name} (يعتمد على البند 1)\n";
echo "  - البند 3: {$workItems[2]->name} (يعتمد على البند 2)\n";

echo "\nالمشروع جاهز للاختبار!\n";
echo "رابط المشروع: /projects/{$project->id}\n";

echo "=== انتهى الإنشاء ===\n";