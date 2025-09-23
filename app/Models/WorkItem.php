<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
    'name',
    'unit',
    'description',
    'total_quantity',
    'expected_quantity_per_day',
    'duration',
    'predecessor_id',
    'lag',
    'shift',
];


    // العلاقة مع البند السابق (إذا كان predecessor_id في نفس الجدول)
    public function predecessor(): BelongsTo
    {
        return $this->belongsTo(WorkItem::class, 'predecessor_id');
    }

    // العلاقة مع البنود التابعة
    public function successors(): HasMany
    {
        return $this->hasMany(WorkItem::class, 'predecessor_id');
    }

    // العلاقة مع ProjectItem (بنود المشروع)
    public function projectItems(): HasMany
    {
        return $this->hasMany(ProjectItem::class);
    }

    // العلاقة مع TemplateItem (بنود التيمبليت)
    public function templateItems(): HasMany
    {
        return $this->hasMany(TemplateItem::class);
    }

}
