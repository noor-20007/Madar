<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectItem extends Model
{
    protected $fillable = [
        'project_id',
        'work_item_id',
        'total_quantity',
        'completed_quantity',
        'start_date',
        'end_date',
        'daily_quantity',
        'estimated_daily_qty',
        'duration',
        'shift',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class)->withTrashed();
    }

      public function dailyProgresses()
    {
        return $this->hasMany(DailyProgress::class);
    }

    public function dailyProgress()
    {
        return $this->hasMany(DailyProgress::class);
    }

    // البنود اللي تيجي بعده (successors)
    // public function successors()
    // {
    //     return $this->belongsToMany(
    //         ProjectItem::class,
    //         'project_item_dependencies',
    //         'predecessor_id',
    //         'successor_id'
    //     )->withPivot('lag', 'shift')->withTimestamps();
    // }

    // البنود اللي قبله (predecessors)
    // public function predecessors()
    // {
    //     return $this->belongsToMany(
    //         ProjectItem::class,
    //         'project_item_dependencies',
    //         'successor_id',
    //         'predecessor_id'
    //     )->withPivot('lag', 'shift')->withTimestamps();
    // }

    // حساب النسبة المئوية للإنجاز
    public function getCompletionPercentageAttribute()
    {
        if ($this->total_quantity == 0) {
            return 0;
        }
        return ($this->completed_quantity / $this->total_quantity) * 100;
    }
}
