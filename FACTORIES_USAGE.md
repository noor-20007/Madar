# 🏭 دليل استخدام Factories

## ✅ تم التفعيل بنجاح!

تم إنشاء وتفعيل Factories للنماذج التالية:
- ✅ `WorkItem`
- ✅ `WorkItemCategory`

---

## 📋 استخدام Factories

### 1️⃣ **إنشاء عنصر واحد**

```php
use App\Models\WorkItem;

// إنشاء عنصر واحد
$item = WorkItem::factory()->create();
```

### 2️⃣ **إنشاء عدة عناصر**

```php
// إنشاء 10 عناصر
$items = WorkItem::factory()->count(10)->create();

// أو
$items = WorkItem::factory(10)->create();
```

### 3️⃣ **إنشاء 100 عنصر**

```php
WorkItem::factory()->count(100)->create();
```

### 4️⃣ **إنشاء 1000 عنصر**

```php
WorkItem::factory()->count(1000)->create();
```

### 5️⃣ **إنشاء عنصر مع قيم محددة**

```php
$item = WorkItem::factory()->create([
    'name' => 'صب خرسانة مسلحة',
    'unit' => 'متر مكعب',
    'description' => 'صب خرسانة مسلحة للأساسات',
]);
```

---

## 🎯 أوامر سريعة

### في Terminal:

```bash
# إنشاء 100 عنصر
php artisan tinker
>>> App\Models\WorkItem::factory()->count(100)->create();

# إنشاء 1000 عنصر
>>> App\Models\WorkItem::factory()->count(1000)->create();
```

### استخدام Seeder:

```bash
# استخدام الـ Seeder الموجود (1000 عنصر)
php artisan db:seed --class=WorkItemsTestSeeder
```

---

## 📊 التحقق من البيانات

### عدد العناصر:

```bash
php artisan tinker
>>> App\Models\WorkItem::count();
>>> App\Models\WorkItemCategory::count();
```

### عرض آخر 5 عناصر:

```bash
>>> App\Models\WorkItem::latest()->take(5)->get(['name', 'unit']);
```

---

## 🧹 حذف البيانات التجريبية

### حذف جميع Work Items:

```bash
php artisan tinker
>>> App\Models\WorkItem::query()->delete();
```

### حذف عناصر معينة:

```bash
# حذف آخر 100 عنصر
>>> App\Models\WorkItem::latest()->take(100)->delete();

# حذف العناصر التي تحتوي على كلمة معينة
>>> App\Models\WorkItem::where('name', 'like', '%اختبار%')->delete();
```

### إعادة ترقيم Auto Increment:

```bash
php artisan tinker
>>> DB::statement('ALTER TABLE work_items AUTO_INCREMENT = 1');
```

---

## 🎨 البيانات المُنشأة

### أنواع البنود (18 نوع):
- صب خرسانة
- توريد وتركيب حديد
- أعمال نجارة
- تركيب بلاط
- تمديد كهرباء
- تمديد سباكة
- دهان جدران
- عزل مائي
- تشطيب داخلي
- حفر وردم
- نقل مخلفات
- توريد مواد
- تركيب أبواب
- تركيب نوافذ
- صيانة دورية
- اختبار جودة
- فحص سلامة
- معايرة أجهزة

### الوحدات (10 وحدات):
- متر مكعب
- متر مربع
- متر طولي
- طن
- كجم
- قطعة
- لتر
- عدد
- كيس
- شيكارة

### التصنيفات (10 فئات):
1. أعمال خرسانية
2. أعمال حديد التسليح
3. أعمال النجارة
4. أعمال البلاط
5. أعمال الكهرباء
6. أعمال السباكة
7. أعمال الدهانات
8. أعمال العزل
9. أعمال التشطيبات
10. أعمال الحفر والردم

---

## 🔧 تخصيص Factory

### موقع الملفات:
- `database/factories/WorkItemFactory.php`
- `database/factories/WorkItemCategoryFactory.php`

### تعديل البيانات:

يمكنك تعديل الـ arrays في Factory لإضافة أنواع جديدة:

```php
// في WorkItemFactory.php
$itemTypes = [
    'صب خرسانة',
    'نوع جديد هنا',  // أضف هنا
    // ...
];
```

---

## 📈 اختبار الأداء

### إنشاء 5000 عنصر للاختبار القوي:

```bash
php artisan tinker
>>> WorkItem::factory()->count(5000)->create();
```

ثم اختبر:
- `/projects/create` - يجب أن يعرض 100 فقط
- `/work-items` - يجب أن يعرض الكل مع pagination

---

## ⚠️ ملاحظات مهمة

1. **الأداء:** إنشاء 1000+ عنصر قد يستغرق 1-2 دقيقة
2. **الذاكرة:** Factory يستخدم ذاكرة أقل من Seeder للأعداد الكبيرة
3. **التنظيف:** استخدم Soft Deletes، لذا العناصر المحذوفة تبقى في الـ DB
4. **الترقيم التلقائي:** كل عنصر له رقم فريد في الاسم

---

## 🎯 أمثلة عملية

### مثال 1: ملء قاعدة بيانات فارغة

```bash
# إنشاء Categories أولاً (إذا لم تكن موجودة)
php artisan db:seed --class=WorkItemsTestSeeder

# أو استخدام Factory
php artisan tinker
>>> App\Models\WorkItem::factory()->count(500)->create();
```

### مثال 2: إضافة عناصر لـ category معينة

```php
$category = WorkItemCategory::first();

WorkItem::factory()->count(50)->create([
    'category_id' => $category->id
]);
```

### مثال 3: إنشاء بيانات واقعية

```php
$realItems = [
    ['name' => 'صب خرسانة عادية', 'unit' => 'م³'],
    ['name' => 'صب خرسانة مسلحة', 'unit' => 'م³'],
    ['name' => 'حديد تسليح', 'unit' => 'طن'],
    ['name' => 'طوب أحمر', 'unit' => 'ألف'],
];

foreach ($realItems as $item) {
    WorkItem::factory()->create($item);
}
```

---

## 📞 الدعم

إذا واجهت أي مشاكل:
1. تأكد من وجود Categories في الـ DB
2. تحقق من أن Models تستخدم `HasFactory` trait
3. تأكد من أن الـ `fillable` في الـ Model يحتوي على الحقول الصحيحة

---

## ✅ الخلاصة

```bash
# ✅ الأوامر الأساسية:

# إنشاء 100 عنصر
WorkItem::factory()->count(100)->create();

# إنشاء 1000 عنصر
WorkItem::factory()->count(1000)->create();

# عرض العدد
WorkItem::count();

# حذف الكل
WorkItem::query()->delete();
```

---

**تم بنجاح! 🎉 الآن يمكنك إنشاء عدد غير محدود من Work Items للاختبار.**

