<?php

namespace App\Support;

class WorkspaceDefaults
{
    public static function taskStatuses(): array
    {
        return [
            ['key' => 'todo', 'name' => 'To Do', 'position' => 1, 'color' => 'slate'],
            ['key' => 'in_progress', 'name' => 'In Progress', 'position' => 2, 'color' => 'indigo'],
            ['key' => 'review', 'name' => 'Review', 'position' => 3, 'color' => 'amber'],
            ['key' => 'done', 'name' => 'Done', 'position' => 4, 'color' => 'emerald'],
        ];
    }
}
