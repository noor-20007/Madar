<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model{


    // Scope for active projects const STATUS_PENDING = 'pending';

 use SoftDeletes;
 const STATUS_PENDING = 'pending';
    const STATUS_ACTIVE = 'active';
    const STATUS_COMPLETED = 'completed';
    protected $fillable = [
        'name',
        'description',
        'client_id',
        'start_date',
        'end_date',
        'status',
        'working_zone',
        'project_type_id',
         'working_days',
    'daily_work_hours',
    'weekly_holidays',
      'is_draft',
    ];

 // في موديل Project
public function employees()
{
    return $this->belongsToMany(Employee::class, 'employee_project', 'project_id', 'employee_id');
}
  public function projectItems()
    {
        return $this->hasMany(ProjectItem::class);
    }

public function type()
{
    return $this->belongsTo(ProjectType::class, 'project_type_id');
}



    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function items()
    {
        return $this->hasMany(ProjectItem::class);
    }


    public function dailyProgress()
    {
        return $this->hasManyThrough(DailyProgress::class, ProjectItem::class);
    }
}
