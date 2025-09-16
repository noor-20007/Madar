<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTemplate extends Model
{
 use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $fillable = ['name', 'description'];

    // البنود الخاصة بالتيمبليت
    public function items(): HasMany
    {
        return $this->hasMany(TemplateItem::class, 'project_template_id');
    }

    // لو عايز تجيب الـ WorkItems مباشرة من التيمبليت
    public function workItems()
    {
        return $this->hasManyThrough(
            WorkItem::class,      // الجدول النهائي
            TemplateItem::class,  // الجدول الوسيط
            'project_template_id', // المفتاح في جدول TemplateItem
            'id',                 // المفتاح الأساسي في جدول WorkItem
            'id',                 // المفتاح الأساسي في جدول ProjectTemplate
            'work_item_id'        // المفتاح الخارجي في جدول TemplateItem
        );
    }
}
