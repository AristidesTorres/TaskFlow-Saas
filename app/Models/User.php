<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function ownedWorkspaces()
    {
        return $this->hasMany(Workspace::class, 'owner_id');
    }

    public function workspaces()
    {
        return $this->belongsToMany(Workspace::class, 'workspace_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    public function taskComments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function findWorkspaceRole(?Workspace $workspace): ?string
    {
        if (! $workspace) {
            return null;
        }

        $pivot = $workspace->members
            ? $workspace->members->firstWhere('id', $this->id)?->pivot
            : $this->workspaces()->where('workspace_id', $workspace->id)->first()?->pivot;

        return $pivot?->role;
    }

    public function hasWorkspaceRole(?Workspace $workspace, string|array $roles): bool
    {
        $role = $this->findWorkspaceRole($workspace);

        if (! $role) {
            return false;
        }

        return in_array($role, Arr::wrap($roles), true);
    }

    public function isWorkspaceOwner(?Workspace $workspace): bool
    {
        if (! $workspace) {
            return false;
        }

        return $workspace->owner_id === $this->id
            || $this->hasWorkspaceRole($workspace, Workspace::ROLE_OWNER);
    }
}
