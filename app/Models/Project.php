<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model{


    // Scope for active projects
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
   
 use SoftDeletes;
    protected $fillable = [
        'name',
        'description',
        'client_id',
        'start_date',
        'end_date',
        'status',
        'working_zone'
    ];

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_project');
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