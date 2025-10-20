<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
    'name',
    'unit',
    'description',
    'category_id',

];

public function category()
{
    return $this->belongsTo(WorkItemCategory::class, 'category_id');
}


    // العلاقة مع البند السابق (إذا كان predecessor_id في نفس الجدول)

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
