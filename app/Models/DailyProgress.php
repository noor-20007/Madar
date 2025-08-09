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
        'notes'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function projectItem()
    {
        return $this->belongsTo(ProjectItem::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}