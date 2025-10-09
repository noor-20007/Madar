<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkItemCategory extends Model
{
    protected $fillable = ['name'];

    public function workItems()
    {
        return $this->hasMany(WorkItem::class, 'category_id');
    }
}
