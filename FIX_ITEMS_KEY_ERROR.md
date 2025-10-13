# إصلاح خطأ Undefined array key "items"

## المشكلة
```
ErrorException
Undefined array key "items"
```

## السبب
في `ProjectController.php`، الـ templates يتم تمريرها للـ views مع `items_count` فقط بدون `items` للحصول على أداء أفضل:

```php
$templates = ProjectTemplate::select('id', 'name', 'description', 'status', 'project_type_id')
    ->withCount('items')
    ->where('status', 'active')
    ->orderBy('name')
    ->get()
    ->map(function ($template) {
        return [
            'id' => $template->id,
            'name' => $template->name,
            'description' => $template->description,
            'items_count' => $template->items_count,  // ← فقط count وليس items
        ];
    });
```

لكن في الـ views كان يتم استخدام:
```php
{{ count($template['items']) }}  // ← خطأ: items غير موجود
```

## الحل المطبق

### 1. تحديث `resources/views/projects/_form.blade.php`
تم تغيير السطر 178:
```php
// قبل
{{ count($template['items']) }} items

// بعد
{{ $template['items_count'] ?? 0 }} items
```

### 2. تحديث `resources/views/projects/edit.blade.php`
تم تغيير السطر 197:
```php
// قبل
{{ count($template['items']) }} items

// بعد
{{ $template['items_count'] ?? 0 }} items
```

## الفائدة
- ✅ إصلاح الخطأ
- ✅ أداء أفضل (يتم تحميل count فقط وليس كل الـ items)
- ✅ استخدام `?? 0` كـ fallback آمن

## للرفع على الـ Host

```bash
git add resources/views/projects/_form.blade.php
git add resources/views/projects/edit.blade.php

git commit -m "Fix: undefined array key 'items' - use items_count instead"

git push origin hadi
```


