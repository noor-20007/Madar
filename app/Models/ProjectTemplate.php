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

    public function items()
    {
        return $this->hasMany(TemplateItem::class);
    }

    public function projectType()
    {
        return $this->belongsTo(ProjectType::class);
    }
}
