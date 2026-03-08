<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkspaceDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Workspace::exists()) {
            return;
        }

        $owner = User::firstOrCreate(
            ['email' => 'demo@taskflow.test'],
            [
                'name' => 'Demo Owner',
                'password' => bcrypt('password'),
            ]
        );

        $workspace = Workspace::create([
            'name' => 'TaskFlow Demo',
            'slug' => 'taskflow-demo',
            'owner_id' => $owner->id,
        ]);

        $workspace->members()->attach($owner->id, ['role' => Workspace::ROLE_OWNER]);

        $members = User::factory()->count(3)->create();
        foreach ($members as $index => $member) {
            $workspace->members()->attach($member->id, [
                'role' => $index === 0 ? Workspace::ROLE_ADMIN : Workspace::ROLE_MEMBER,
            ]);
        }

        $statuses = TaskStatus::where('workspace_id', $workspace->id)
            ->orderBy('position')
            ->get();

        $projects = collect(['Onboarding clientes', 'Infraestructura', 'Crecimiento'])
            ->map(fn ($name) => $workspace->projects()->create([
                'name' => $name,
                'slug' => Str::slug($name).'-'.Str::random(4),
            ]));

        foreach ($projects as $project) {
            foreach ($statuses as $status) {
                Task::factory()->count(2)->create([
                    'workspace_id' => $workspace->id,
                    'project_id' => $project->id,
                    'task_status_id' => $status->id,
                    'assignee_id' => $members->random()->id,
                ]);
            }
        }
    }
}
