<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyProgress extends Model
{
    protected $fillable = [
        'project_id',
        'project_item_id',
        'employee_id',
        'progress_date',
        'quantity',
        'notes',
        'completion_percentage',
    ];

    protected $appends = ['auto_completion_percentage'];

    // أضف هذه الخاصية لتحويل التواريخ إلى كائنات Carbon
    protected $casts = [
        'progress_date' => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class)->withDefault([
            'name' => 'مشروع غير متوفر'
        ]);
    }

    public function projectItem()
    {
        return $this->belongsTo(ProjectItem::class, 'project_item_id')->withDefault([
            'name' => 'بند غير متوفر',
            'total_quantity' => 0,
            'completed_quantity' => 0
        ]);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class)->withDefault([
            'name' => 'موظف غير معروف'
        ]);
    }

    public function getAutoCompletionPercentageAttribute()
    {
        if ($this->projectItem && $this->projectItem->total_quantity > 0) {
            return round(($this->projectItem->completed_quantity / $this->projectItem->total_quantity) * 100, 2);
        }
        return 0;
    }
}
