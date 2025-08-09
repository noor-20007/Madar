<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkItem extends Model
{
    protected $fillable = [
        'name',
        'unit',
        'description'
    ];

    public function projectItems()
    {
        return $this->hasMany(ProjectItem::class);
    }
}