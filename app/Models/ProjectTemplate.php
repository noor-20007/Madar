<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'status',
        'project_type_id',
        'working_days',
        'daily_work_hours',
        'weekly_holidays',
        'working_zone',
    ];

    protected $casts = [
        'working_days' => 'integer',
        'daily_work_hours' => 'integer',
    ];

    /**
     * Get template items from project_items table
     */
    public function items()
    {
        return $this->hasMany(ProjectItem::class, 'project_template_id')->orderBy('item_order');
    }

    /**
     * Legacy: Get template items from template_items table (for backward compatibility)
     */
    public function legacyItems()
    {
        return $this->hasMany(TemplateItem::class);
    }

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class);
    }

    /**
     * Get subprojects relationship (like Project)
     */
    public function subprojects()
    {
        return $this->hasMany(Subproject::class, 'project_template_id');
    }
}
