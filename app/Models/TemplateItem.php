<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_template_id',
        'work_item_id',
        'default_quantity',
        'estimated_daily_qty',
        'duration',
        'predecessor',
        'dependency_type',
        'lag',
        'notes',
        'item_order',
    ];

    protected $casts = [
        'default_quantity' => 'decimal:2',
   'estimated_daily_qty' => 'decimal:2',
        'duration' => 'integer',
        'lag' => 'integer',

    ];

    public function workItem()
    {
        return $this->belongsTo(WorkItem::class);
    }

    public function template()
    {
        return $this->belongsTo(ProjectTemplate::class);
    }
    public function predecessorItem()
    {
        // Since predecessor is stored as work_item_id, we need to find the template item with that work_item_id within the same template
        return $this->hasOne(TemplateItem::class, 'work_item_id', 'predecessor')
                    ->where('project_template_id', $this->project_template_id);
    }
    
    public function predecessorWorkItem()
    {
        return $this->belongsTo(WorkItem::class, 'predecessor');
    }
}
