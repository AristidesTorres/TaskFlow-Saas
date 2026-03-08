<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkspaceFlowsTest extends TestCase
{
    use RefreshDatabase;


    public function test_user_without_workspace_is_redirected_to_create_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('workspaces.create'));
    }

    public function test_member_can_view_workspace_dashboard(): void
    {
        $user = User::factory()->create();
        $workspace = $this->createWorkspaceFor($user);

        $response = $this->actingAs($user)->get(route('workspaces.dashboard', $workspace));

        $response->assertOk();
        $response->assertSee($workspace->name);
    }

    public function test_owner_can_create_project_inside_workspace(): void
    {
        $user = User::factory()->create();
        $workspace = $this->createWorkspaceFor($user);

        $response = $this->actingAs($user)->post(route('workspaces.projects.store', $workspace), [
            'name' => 'Proyecto Demo',
            'description' => 'Descripción',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('projects', [
            'workspace_id' => $workspace->id,
            'name' => 'Proyecto Demo',
        ]);
    }

    public function test_owner_can_create_task_in_workspace(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);

        $user = User::factory()->create();
        $workspace = $this->createWorkspaceFor($user);
        $status = TaskStatus::where('workspace_id', $workspace->id)->firstOrFail();

        $response = $this->actingAs($user)->post(route('workspaces.tasks.store', $workspace), [
            'title' => 'Tarea demo',
            'task_status_id' => $status->id,
        ]);

        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tasks', [
            'workspace_id' => $workspace->id,
            'title' => 'Tarea demo',
        ]);
    }

    protected function createWorkspaceFor(User $user): Workspace
    {
        $workspace = Workspace::create([
            'name' => 'Workspace '.$user->id,
            'slug' => Str::slug('workspace-'.$user->id.'-'.Str::random(4)),
            'owner_id' => $user->id,
        ]);

        $workspace->members()->syncWithoutDetaching([
            $user->id => ['role' => Workspace::ROLE_OWNER],
        ]);

        return $workspace->fresh();
    }
}
