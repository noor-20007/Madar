# إصلاح حساب نسبة الإنجاز على مستوى المشروع

## المشكلة
كان حساب نسبة الإنجاز الإجمالية للمشروع يتم بطريقة غير فعالة وقد تكون غير دقيقة:
- كان يعيد حساب المجموع من جدول `daily_progress` في كل مرة
- أبطأ في الأداء للمشاريع الكبيرة
- قد يكون غير متسق مع `completed_quantity` المخزن في `project_items`

## الحل
تم تحسين الكود لاستخدام `completed_quantity` المخزن مباشرة من جدول `project_items`:

### 1. إضافة دالة موحدة في Project Model
**ملف:** `app/Models/Project.php`

```php
/**
 * Calculate overall project progress percentage
 * يحسب نسبة الإنجاز الإجمالية للمشروع بناءً على completed_quantity
 * يتعامل بشكل صحيح مع البنود المكررة (كل بند له project_item_id منفصل)
 */
public function getOverallProgressAttribute()
{
    $totalQuantity = $this->items->sum('total_quantity');
    $completedQuantity = $this->items->sum('completed_quantity');

    if ($totalQuantity <= 0) {
        return 0;
    }

    return round(($completedQuantity / $totalQuantity) * 100, 1);
}
```

### 2. تحديث ProjectController
**ملف:** `app/Http/Controllers/ProjectController.php`

**قبل:**
```php
$totalQuantity = $project->items->sum('total_quantity');
$completedQuantity = $project->items->sum(function ($item) {
    return $item->dailyProgress->sum('quantity');
});
$overallProgress = $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100, 1) : 0;
```

**بعد:**
```php
// استخدام الدالة الموحدة من Model التي تتعامل بشكل صحيح مع البنود المكررة
$overallProgress = $project->overall_progress;
```

### 3. تحديث DashboardController
**ملف:** `app/Http/Controllers/DashboardController.php`

#### أ. في دالة index():
**قبل:**
```php
$projects = $query->with(['items', 'dailyProgress'])->get()->map(function ($project) {
    $totalQuantity = $project->items->sum('total_quantity');
    $completedQuantity = $project->dailyProgress->sum('quantity');
    
    $project->progress = $totalQuantity > 0
        ? round(($completedQuantity / $totalQuantity) * 100)
        : 0;
    
    return $project;
});
```

**بعد:**
```php
$projects = $query->with(['items'])->get()->map(function ($project) {
    $project->progress = $project->overall_progress;
    $project->total_quantity = $project->items->sum('total_quantity');
    return $project;
});
```

#### ب. في دالة calculateOverallProgress():
**قبل:**
```php
private function calculateOverallProgress()
{
    $totalQuantity = ProjectItem::sum('total_quantity');
    $completedQuantity = DailyProgress::sum('quantity');
    
    return $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
}
```

**بعد:**
```php
private function calculateOverallProgress()
{
    $totalQuantity = ProjectItem::sum('total_quantity');
    // استخدام completed_quantity المخزن بدلاً من إعادة الحساب من daily_progress
    $completedQuantity = ProjectItem::sum('completed_quantity');
    
    return $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
}
```

#### ج. في دالة calculateFilteredProgress():
**قبل:**
```php
private function calculateFilteredProgress($projects)
{
    if ($projects->isEmpty()) {
        return 0;
    }
    
    $totalQuantity = $projects->sum('total_quantity');
    $completedQuantity = 0;
    
    foreach ($projects as $project) {
        if ($project->dailyProgress) {
            $completedQuantity += $project->dailyProgress->sum('quantity');
        }
    }
    
    return $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
}
```

**بعد:**
```php
private function calculateFilteredProgress($projects)
{
    if ($projects->isEmpty()) {
        return 0;
    }
    
    $totalQuantity = $projects->sum('total_quantity');
    $completedQuantity = 0;
    
    // استخدام completed_quantity المخزن من البنود بدلاً من daily_progress
    foreach ($projects as $project) {
        if ($project->items) {
            $completedQuantity += $project->items->sum('completed_quantity');
        }
    }
    
    return $totalQuantity > 0 ? round(($completedQuantity / $totalQuantity) * 100) : 0;
}
```

## الفوائد

### 1. معالجة البنود المكررة بشكل صحيح
- كل بند له `project_item_id` منفصل في الجدول
- كل بند له `completed_quantity` خاص به
- يتم جمع جميع البنود (المكررة وغير المكررة) بشكل صحيح

### 2. تحسين الأداء
- عدم الحاجة لعمل JOIN مع جدول `daily_progress`
- استخدام القيم المخزنة مباشرة بدلاً من إعادة الحساب
- أسرع للمشاريع الكبيرة التي تحتوي على آلاف السجلات

### 3. الدقة والاتساق
- `completed_quantity` يتم تحديثه تلقائياً عند إضافة أو تعديل `daily_progress`
- ضمان اتساق البيانات في جميع أنحاء التطبيق
- دالة موحدة للحساب تستخدم في جميع الأماكن

### 4. سهولة الصيانة
- دالة واحدة موحدة في Model بدلاً من تكرار نفس الكود
- سهولة التعديل والتحسين في المستقبل
- كود أكثر وضوحاً وقابلية للقراءة

## آلية عمل البنود المكررة

### مثال عملي:
إذا كان لديك مشروع به:
- بند 1: حفر (work_item_id = 5) - الكمية: 100 - المنجز: 50
- بند 2: حفر (work_item_id = 5) - الكمية: 150 - المنجز: 75
- بند 3: صب (work_item_id = 8) - الكمية: 200 - المنجز: 100

**الحساب الصحيح:**
```
total_quantity = 100 + 150 + 200 = 450
completed_quantity = 50 + 75 + 100 = 225
progress = (225 / 450) * 100 = 50%
```

**البيانات في الجداول:**
```sql
project_items:
| id | project_id | work_item_id | total_quantity | completed_quantity |
|----|------------|--------------|----------------|-------------------|
| 1  | 1          | 5            | 100            | 50                |
| 2  | 1          | 5            | 150            | 75                |
| 3  | 1          | 8            | 200            | 100               |

daily_progress:
| id | project_id | project_item_id | quantity |
|----|------------|-----------------|----------|
| 1  | 1          | 1               | 20       |
| 2  | 1          | 1               | 30       |
| 3  | 1          | 2               | 40       |
| 4  | 1          | 2               | 35       |
| 5  | 1          | 3               | 100      |
```

**ملاحظة:** كل `project_item_id` منفصل، لذا لا يوجد تداخل في البيانات حتى لو كان `work_item_id` متكرر.

## الاختبار

للتأكد من صحة التعديلات:

1. تحقق من عرض نسبة الإنجاز في صفحة تفاصيل المشروع
2. تحقق من Dashboard أن النسب صحيحة
3. أضف daily progress جديد وتأكد أن النسبة تتحدث
4. تحقق من المشاريع التي تحتوي على بنود مكررة

## تاريخ التعديل
- **التاريخ:** 2025-11-10
- **المطور:** AI Assistant
- **السبب:** طلب من المستخدم لإصلاح حساب نسبة الإنجاز مع البنود المكررة

