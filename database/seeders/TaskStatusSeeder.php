<?php

namespace Database\Seeders;

use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workspaces = Workspace::query()->select('id')->get();

        $defaults = [
            ['key' => 'todo', 'name' => 'To Do', 'position' => 1, 'color' => 'slate'],
            ['key' => 'in_progress', 'name' => 'In Progress', 'position' => 2, 'color' => 'indigo'],
            ['key' => 'review', 'name' => 'Review', 'position' => 3, 'color' => 'amber'],
            ['key' => 'done', 'name' => 'Done', 'position' => 4, 'color' => 'emerald'],
        ];

        foreach ($workspaces as $workspace) {
            foreach ($defaults as $status) {
                DB::table('task_statuses')->updateOrInsert(
                    ['workspace_id' => $workspace->id, 'key' => $status['key']],
                    [
                        'name' => $status['name'],
                        'position' => $status['position'],
                        'color' => $status['color'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
