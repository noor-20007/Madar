<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\DailyProgress;
use App\Models\Employee;
use App\Models\ItemStatus;
use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\ProjectType;
use App\Models\WorkItem;
use App\Models\WorkItemCategory;
use Illuminate\Database\Seeder;

class DemoScreenshotSeeder extends Seeder
{
    public function run(): void
    {
        $client = Client::firstOrCreate(
            ['email' => 'demo.client@example.test'],
            [
                'name' => 'شركة أفق للتطوير',
                'contact_person' => 'نورا حمدان',
                'address' => 'الرياض',
            ],
        );

        $projectType = ProjectType::firstOrCreate(['name' => 'تطوير عمراني']);

        $categories = [
            'civil' => WorkItemCategory::firstOrCreate(['name' => 'الأعمال المدنية']),
            'electrical' => WorkItemCategory::firstOrCreate(['name' => 'الأعمال الكهربائية']),
            'finishing' => WorkItemCategory::firstOrCreate(['name' => 'أعمال التشطيب']),
            'systems' => WorkItemCategory::firstOrCreate(['name' => 'الأنظمة والتجهيزات']),
        ];

        $statuses = [
            'pending' => ItemStatus::firstOrCreate(
                ['name' => 'لم يبدأ'],
                ['color' => 'secondary', 'icon' => 'fa-circle', 'order' => 1, 'is_active' => true],
            ),
            'in_progress' => ItemStatus::firstOrCreate(
                ['name' => 'قيد التنفيذ'],
                ['color' => 'primary', 'icon' => 'fa-spinner', 'order' => 2, 'is_active' => true],
            ),
            'completed' => ItemStatus::firstOrCreate(
                ['name' => 'مكتمل'],
                ['color' => 'success', 'icon' => 'fa-circle-check', 'order' => 3, 'is_active' => true],
            ),
        ];

        $employees = [
            Employee::firstOrCreate(
                ['email' => 'sara.demo@example.test'],
                ['name' => 'سارة العتيبي', 'position' => 'مديرة مشاريع'],
            ),
            Employee::firstOrCreate(
                ['email' => 'omar.demo@example.test'],
                ['name' => 'عمر الحربي', 'position' => 'مهندس موقع'],
            ),
            Employee::firstOrCreate(
                ['email' => 'layan.demo@example.test'],
                ['name' => 'ليان منصور', 'position' => 'منسقة مشاريع'],
            ),
        ];

        $projects = [
            [
                'name' => 'تطوير المرافق العامة',
                'description' => 'بيانات تجريبية لعرض مدار.',
                'status' => Project::STATUS_ACTIVE,
                'start_date' => now()->subDays(18),
                'end_date' => now()->addDays(42),
                'employees' => [0, 1, 2],
                'items' => [
                    [
                        'name' => 'أعمال الأساسات',
                        'category' => 'civil',
                        'unit' => 'متر مكعب',
                        'total' => 1000,
                        'completed' => 650,
                        'status' => 'in_progress',
                        'employee' => 1,
                        'updates' => [[3, 180], [2, 220], [1, 250]],
                    ],
                    [
                        'name' => 'تمديدات الكهرباء',
                        'category' => 'electrical',
                        'unit' => 'نقطة',
                        'total' => 400,
                        'completed' => 210,
                        'status' => 'in_progress',
                        'employee' => 2,
                        'updates' => [[6, 60], [4, 70], [1, 80]],
                    ],
                    [
                        'name' => 'تنسيق الموقع',
                        'category' => 'finishing',
                        'unit' => 'متر مربع',
                        'total' => 250,
                        'completed' => 80,
                        'status' => 'in_progress',
                        'employee' => 0,
                        'updates' => [[5, 30], [3, 25], [1, 25]],
                    ],
                ],
            ],
            [
                'name' => 'تجديد المقر الإداري',
                'description' => 'بيانات تجريبية لعرض مدار.',
                'status' => Project::STATUS_COMPLETED,
                'start_date' => now()->subDays(100),
                'end_date' => now()->subDays(24),
                'employees' => [0, 2],
                'items' => [
                    [
                        'name' => 'تجهيز المساحات الداخلية',
                        'category' => 'finishing',
                        'unit' => 'متر مربع',
                        'total' => 300,
                        'completed' => 300,
                        'status' => 'completed',
                        'employee' => 0,
                        'updates' => [[32, 120], [30, 100], [28, 80]],
                    ],
                    [
                        'name' => 'تركيب أنظمة التكييف',
                        'category' => 'systems',
                        'unit' => 'وحدة',
                        'total' => 200,
                        'completed' => 200,
                        'status' => 'completed',
                        'employee' => 2,
                        'updates' => [[32, 75], [30, 75], [28, 50]],
                    ],
                ],
            ],
            [
                'name' => 'تأهيل مركز الخدمات',
                'description' => 'بيانات تجريبية لعرض مدار.',
                'status' => Project::STATUS_PENDING,
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(67),
                'employees' => [1, 2],
                'items' => [
                    [
                        'name' => 'تجهيز الموقع',
                        'category' => 'civil',
                        'unit' => 'موقع',
                        'total' => 1,
                        'completed' => 0,
                        'status' => 'pending',
                        'employee' => 1,
                        'updates' => [],
                    ],
                    [
                        'name' => 'تركيب أنظمة المراقبة',
                        'category' => 'systems',
                        'unit' => 'كاميرا',
                        'total' => 24,
                        'completed' => 0,
                        'status' => 'pending',
                        'employee' => 2,
                        'updates' => [],
                    ],
                ],
            ],
        ];

        foreach ($projects as $projectOrder => $projectData) {
            $project = Project::firstOrCreate(
                ['name' => $projectData['name'], 'description' => $projectData['description']],
                [
                    'client_id' => $client->id,
                    'project_type_id' => $projectType->id,
                    'working_zone' => 'الرياض',
                    'start_date' => $projectData['start_date']->toDateString(),
                    'end_date' => $projectData['end_date']->toDateString(),
                    'working_days' => 5,
                    'daily_work_hours' => 8,
                    'weekly_holidays' => 'الجمعة والسبت',
                    'status' => $projectData['status'],
                    'is_draft' => false,
                ],
            );

            $project->employees()->syncWithoutDetaching(
                collect($projectData['employees'])
                    ->map(fn (int $index) => $employees[$index]->id)
                    ->all(),
            );

            foreach ($projectData['items'] as $itemOrder => $itemData) {
                $workItem = WorkItem::firstOrCreate(
                    ['name' => $itemData['name']],
                    [
                        'unit' => $itemData['unit'],
                        'description' => 'بند تجريبي لمشروع ' . $project->name,
                        'category_id' => $categories[$itemData['category']]->id,
                    ],
                );

                $total = $itemData['total'];
                $completed = $itemData['completed'];
                $duration = max(
                    1,
                    (int) $projectData['start_date']->diffInDays($projectData['end_date']),
                );

                $projectItem = ProjectItem::firstOrCreate(
                    ['project_id' => $project->id, 'work_item_id' => $workItem->id],
                    [
                        'item_label' => $itemData['name'],
                        'total_quantity' => $total,
                        'estimated_daily_qty' => round($total / $duration, 2),
                        'duration' => $duration,
                        'completed_quantity' => $completed,
                        'remaining_quantity' => $total - $completed,
                        'start_date' => $projectData['start_date']->toDateString(),
                        'end_date' => $projectData['end_date']->toDateString(),
                        'planned_end_date' => $projectData['end_date']->toDateString(),
                        'daily_quantity' => round($total / $duration, 2),
                        'shift' => 'صباحي',
                        'lag' => 0,
                        'dependency_type' => 'end_to_start',
                        'item_order' => $itemOrder + 1,
                        'notes' => 'بند ضمن بيانات العرض التجريبية.',
                        'is_measurable' => true,
                        'item_status_id' => $statuses[$itemData['status']]->id,
                    ],
                );

                foreach ($itemData['updates'] as $updateIndex => [$daysAgo, $quantity]) {
                    $employee = $employees[($itemData['employee'] + $updateIndex) % count($employees)];
                    $progressDate = now()->subDays($daysAgo)->toDateString();

                    DailyProgress::firstOrCreate(
                        [
                            'project_item_id' => $projectItem->id,
                            'employee_id' => $employee->id,
                            'progress_date' => $progressDate,
                        ],
                        [
                            'project_id' => $project->id,
                            'quantity' => $quantity,
                            'completion_percentage' => round(($completed / $total) * 100, 2),
                            'notes' => 'تحديث تجريبي لأعمال اليوم.',
                        ],
                    );
                }
            }
        }
    }
}
