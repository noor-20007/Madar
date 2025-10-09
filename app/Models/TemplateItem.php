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
        return $this->belongsTo(TemplateItem::class, 'predecessor');
    }
}
