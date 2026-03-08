<?php

namespace App\Observers;

use App\Models\TaskStatus;
use App\Models\Workspace;
use App\Support\WorkspaceDefaults;

class WorkspaceObserver
{
    /**
     * Handle the Workspace "created" event.
     */
    public function created(Workspace $workspace): void
    {
        $defaults = WorkspaceDefaults::taskStatuses();

        foreach ($defaults as $status) {
            TaskStatus::firstOrCreate(
                [
                    'workspace_id' => $workspace->id,
                    'key' => $status['key'],
                ],
                [
                    'name' => $status['name'],
                    'position' => $status['position'],
                    'color' => $status['color'],
                ]
            );
        }

        if ($workspace->owner_id) {
            $workspace->members()->syncWithoutDetaching([
                $workspace->owner_id => ['role' => 'owner'],
            ]);
        }
    }

    /**
     * Handle the Workspace "updated" event.
     */
    public function updated(Workspace $workspace): void
    {
        //
    }

    /**
     * Handle the Workspace "deleted" event.
     */
    public function deleted(Workspace $workspace): void
    {
        //
    }

    /**
     * Handle the Workspace "restored" event.
     */
    public function restored(Workspace $workspace): void
    {
        //
    }

    /**
     * Handle the Workspace "force deleted" event.
     */
    public function forceDeleted(Workspace $workspace): void
    {
        //
    }
}
