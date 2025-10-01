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
        'lag',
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

    public function getCompletionPercentageAttribute()
    {
        if ($this->total_quantity == 0) {
            return 0;
        }
        return ($this->completed_quantity / $this->total_quantity) * 100;
    }
}
