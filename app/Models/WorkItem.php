<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class WorkItem extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'unit',
        'description',
        'expected_quantity_per_day'

    ];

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
