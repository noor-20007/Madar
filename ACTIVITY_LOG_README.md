# نظام تسجيل الأنشطة (Activity Log System)

## نظرة عامة
تم إنشاء نظام شامل لتسجيل جميع الأنشطة في التطبيق، يتيح تتبع التغييرات والإجراءات التي يقوم بها المستخدمون على النماذج المختلفة.

## الميزات
- ✅ تسجيل تلقائي لإنشاء/تحديث/حذف النماذج
- ✅ تتبع المستخدم الذي قام بالإجراء
- ✅ تخزين خصائص مفصلة لكل نشاط
- ✅ تصفية وبحث متقدم في السجلات
- ✅ عرض الأنشطة حسب المستخدم أو النموذج
- ✅ واجهة مستخدم جميلة وسهلة الاستخدام

## الملفات المُنشأة

### 1. قاعدة البيانات
- `database/migrations/2025_01_01_000000_create_activity_log_table.php` - جدول تسجيل الأنشطة

### 2. النماذج
- `app/Models/Activity.php` - نموذج النشاط

### 3. الخدمات
- `app/Services/ActivityLogService.php` - خدمة تسجيل الأنشطة

### 4. المتحكمات
- `app/Http/Controllers/ActivityLogController.php` - متحكم عرض الأنشطة

### 5. المراقبون (Observers)
- `app/Observers/ProjectObserver.php` - مراقب المشاريع
- `app/Observers/EmployeeObserver.php` - مراقب الموظفين
- `app/Observers/ClientObserver.php` - مراقب العملاء

### 6. الصفحات
- `resources/views/activity-logs/index.blade.php` - صفحة قائمة الأنشطة
- `resources/views/activity-logs/show.blade.php` - صفحة تفاصيل النشاط
- `resources/views/activity-logs/user-activities.blade.php` - أنشطة مستخدم محدد
- `resources/views/activity-logs/subject-activities.blade.php` - أنشطة نموذج محدد

### 7. المسارات
- `/activity-logs` - قائمة جميع الأنشطة
- `/activity-logs/{id}` - تفاصيل نشاط محدد
- `/activity-logs/user/{userId}/activities` - أنشطة مستخدم محدد
- `/activity-logs/subject/{type}/{id}/activities` - أنشطة نموذج محدد

## كيفية الاستخدام

### 1. تسجيل نشاط يدوي
```php
use App\Services\ActivityLogService;

// تسجيل نشاط بسيط
ActivityLogService::log('تم تحديث حالة المشروع', $project, 'status_updated');

// تسجيل إنشاء
ActivityLogService::created($project, ['name' => $project->name], 'projects');

// تسجيل تحديث
ActivityLogService::updated($project, $changes, 'projects');

// تسجيل حذف
ActivityLogService::deleted($project, ['name' => $project->name], 'projects');

// تسجيل حدث مخصص
ActivityLogService::event('تم تغيير حالة المشروع', $project, 'status_change', [
    'old_status' => 'pending',
    'new_status' => 'active'
], 'projects');
```

### 2. إضافة مراقب لنموذج جديد
```php
// إنشاء Observer
namespace App\Observers;

use App\Models\YourModel;
use App\Services\ActivityLogService;

class YourModelObserver
{
    public function created(YourModel $model): void
    {
        ActivityLogService::created($model, [
            'name' => $model->name,
            // خصائص أخرى...
        ], 'your_models');
    }

    public function updated(YourModel $model): void
    {
        $changes = $model->getChanges();
        $original = $model->getOriginal();
        
        $properties = [];
        foreach ($changes as $field => $newValue) {
            if ($field !== 'updated_at') {
                $properties[$field] = [
                    'old' => $original[$field] ?? null,
                    'new' => $newValue
                ];
            }
        }
        
        if (!empty($properties)) {
            ActivityLogService::updated($model, $properties, 'your_models');
        }
    }

    public function deleted(YourModel $model): void
    {
        ActivityLogService::deleted($model, [
            'name' => $model->name,
        ], 'your_models');
    }
}

// تسجيل Observer في AppServiceProvider
use App\Models\YourModel;
use App\Observers\YourModelObserver;

public function boot(): void
{
    // ... الكود الموجود
    
    YourModel::observe(YourModelObserver::class);
}
```

### 3. عرض الأنشطة في الكود
```php
use App\Services\ActivityLogService;

// الحصول على أنشطة نموذج محدد
$projectActivities = ActivityLogService::getSubjectActivities($project, 'projects');

// الحصول على أنشطة مستخدم محدد
$userActivities = ActivityLogService::getUserActivities($user, 'projects');

// الحصول على جميع الأنشطة مع تصفية
$allActivities = ActivityLogService::getAllActivities('projects', 'created', 50);
```

## التصفية والبحث

### تصفية حسب:
- **نوع السجل**: projects, employees, clients
- **نوع الحدث**: created, updated, deleted, custom
- **نوع النموذج**: Project, Employee, Client
- **المستخدم**: من قام بالإجراء
- **التاريخ**: من تاريخ إلى تاريخ

### أمثلة على الاستعلامات:
```php
// أنشطة المشاريع فقط
$projectActivities = Activity::inLog('projects')->get();

// أنشطة التحديث فقط
$updateActivities = Activity::forEvent('updated')->get();

// أنشطة مستخدم محدد
$userActivities = Activity::causedBy($user)->get();

// أنشطة نموذج محدد
$modelActivities = Activity::forSubject($project)->get();
```

## إضافة رابط في القائمة

تم إضافة رابط "Activity Logs" في الشريط الجانبي:
```blade
<li class="nav-item">
    <a class="nav-link text-dark" href="{{ route('activity-logs.index') }}">
        <i class="fas fa-history"></i> Activity Logs
    </a>
</li>
```

## تشغيل النظام

### 1. تشغيل الهجرة
```bash
php artisan migrate
```

### 2. تشغيل Seeder (اختياري)
```bash
php artisan db:seed --class=ActivityLogSeeder
```

### 3. الوصول إلى النظام
- انتقل إلى `/activity-logs` لعرض جميع الأنشطة
- استخدم الروابط في الصفحات المختلفة للوصول إلى أنشطة محددة

## تخصيص النظام

### 1. إضافة حقول جديدة
يمكن إضافة حقول جديدة إلى جدول `activity_log` عن طريق:
- إنشاء migration جديد
- تحديث نموذج `Activity`
- تحديث `ActivityLogService`

### 2. تخصيص الواجهة
يمكن تخصيص صفحات العرض في:
- `resources/views/activity-logs/`
- إضافة CSS مخصص
- تعديل JavaScript للتفاعل

### 3. إضافة أنواع أحداث جديدة
```php
// في ActivityLogService
public static function statusChanged(Model $subject, string $oldStatus, string $newStatus, ?string $logName = null): Activity
{
    return self::log(
        "Status changed from {$oldStatus} to {$newStatus}",
        $subject,
        'status_changed',
        ['old_status' => $oldStatus, 'new_status' => $newStatus],
        $logName
    );
}
```

## الأمان

- جميع الصفحات محمية بـ middleware `auth`
- يمكن إضافة صلاحيات إضافية باستخدام Spatie Laravel Permission
- تسجيل تلقائي للمستخدم الحالي كـ "causer"

## الدعم

لأي استفسارات أو مشاكل:
1. تحقق من سجلات Laravel في `storage/logs/`
2. تأكد من تشغيل الهجرات
3. تحقق من تسجيل Observers في `AppServiceProvider`

## التطوير المستقبلي

- [ ] إضافة تصدير الأنشطة (PDF, Excel)
- [ ] إضافة إشعارات للأنشطة المهمة
- [ ] إضافة رسوم بيانية وإحصائيات
- [ ] دعم التسجيل في ملفات خارجية
- [ ] إضافة API للأنشطة
