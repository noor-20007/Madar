2025-11-27
اختبار Circular Dependency:

- أضف 3 بنود: A, B, C- اجعل A يعتمد على B- اجعل B يعتمد على C- اجعل C يعتمد على A- ستظهر رسالة: ⚠️ تبعية دائرية!
اختبار Auto-save:

- افتح صفحة إنشاء مشروع جديد- أضف اسم + بند واحد- انتظر دقيقتين- ستظهر: 💾 تم الحفظ التلقائي
اختبار تنظيف Subprojects:

- أضف بنود في subproject "كهرباء"- احذف كل البنود- احفظ المشروع- النتيجة: لن يتم حفظ "كهرباء" لأنه فارغ ✅

___________________________________

إضافة checkbox في صفحة create/edit للمشروع
في الجدول مع باقي الحقول
يتم حفظه في قاعدة البيانات
إضافة badges في صفحات daily-progress
index: badge "قابل للقياس" أو "غير قابل للقياس"
create: badge "قابل للقياس" أو "غير قابل للقياس" + إخفاء حقل الكمية للبنود غير القابلة للقياس
edit: badge "قابل للقياس" أو "غير قابل للقياس"
تحديث حساب متوسط الإنجاز
على مستوى Subproject: يحسب فقط من البنود القابلة للقياس
على مستوى المشروع: يحسب فقط من البنود القابلة للقياس

___________________________________

2025-12-01

إصلاح Route Conflict - مشكلة "store-from-form":
- المشكلة: عند الوصول إلى /projects/17/edit كان يظهر خطأ "No query results for model [App\Models\ProjectTemplate] store-from-form"
- السبب: Laravel كان يحاول match route "store-from-form" كـ project_template parameter في resource route
- الحل:
  * نقل routes المحددة (store-from-form, store-from-project) قبل resource routes في routes/web.php
  * إضافة Route::pattern('project_template', '[0-9]+') في بداية routes/web.php لمنع matching النصوص كـ IDs
  * إضافة دعم PUT method للـ route store-from-form باستخدام Route::match(['POST', 'PUT'], ...) لحل مشكلة "PUT method is not supported"
- الملفات المعدلة: routes/web.php

إزالة Validations من حفظ القالب:
- المشكلة: عند حفظ القالب من النموذج كان يظهر أخطاء validation مثل "The items.item_1_1764533031820.default_quantity field is required"
- الحل: تعديل method storeFromForm في ProjectTemplateController لإزالة جميع validations
- التغييرات:
  * إزالة $request->validate() بالكامل
  * أخذ البيانات مباشرة من $request->input() بدون التحقق
  * استخدام قيم افتراضية للبيانات المفقودة:
    - default_quantity: يستخدم total_quantity إذا موجود، وإلا 1
    - estimated_daily_qty: 0 إذا مفقود
    - duration: 0 إذا مفقود
    - item_order: يتم توليده تلقائياً إذا مفقود
  * تخطي العناصر التي لا تحتوي على work_item_id
- الملفات المعدلة: app/Http/Controllers/ProjectTemplateController.php

تعديل حفظ Draft - حفظ فقط Items:
- المطلوب: عند حفظ draft، يجب حفظ فقط الـ items بدون باقي البيانات
- الحل: تعديل createProject و updateProject في ProjectService
- التغييرات في createProject:
  * إذا كان draft: ينشئ مشروع ببيانات أساسية فقط (name إذا موجود، وإلا اسم افتراضي)
  * يحفظ فقط الـ items
  * لا يحفظ: client_id, dates, employees, subprojects, project_type_id, working_zone
  * يضع is_draft = true
- التغييرات في updateProject:
  * إذا كان draft: يحدث فقط الـ items و name (إذا موجود)
  * لا يحدث: client_id, dates, employees, subprojects, project_type_id, working_zone
  * يضع is_draft = true
- الملفات المعدلة: app/Services/ProjectService.php