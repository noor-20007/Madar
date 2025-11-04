<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\ProjectItem;
use App\Models\WorkItem;

class ProjectItemRepository
{
    public function createItem(Project $project, array $itemData): ProjectItem
    {
        return $project->items()->create($itemData);
    }

    public function deleteAllItems(Project $project): void
    {
        $project->items()->delete();
    }

    public function updateItem(int $itemId, array $itemData): ProjectItem
    {
        $item = ProjectItem::findOrFail($itemId);
        $item->update($itemData);
        return $item->fresh();
    }

    public function deleteItem(int $itemId): void
    {
        ProjectItem::where('id', $itemId)->delete();
    }

    public function updateItemPredecessor(int $itemId, ?int $predecessorId): void
    {
        ProjectItem::where('id', $itemId)
            ->update(['predecessor' => $predecessorId]);
    }

    public function getWorkItemById(int $workItemId): ?WorkItem
    {
        return WorkItem::find($workItemId);
    }
}
