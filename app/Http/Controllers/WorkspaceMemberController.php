<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WorkspaceMemberController extends Controller
{
    public function store(Request $request, Workspace $workspace)
    {
        Gate::authorize('workspace.manage', $workspace);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'name' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:owner,admin,member'],
        ]);

        $user = User::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'] ?? Str::before($data['email'], '@'),
                'password' => Hash::make(Str::random(32)),
            ]
        );

        if ($workspace->members()->where('user_id', $user->id)->exists()) {
            $workspace->members()->updateExistingPivot($user->id, ['role' => $data['role']]);
        } else {
            $workspace->members()->attach($user->id, ['role' => $data['role']]);
        }

        return back()->with('status', 'Miembro agregado o actualizado correctamente.');
    }

    public function update(Request $request, Workspace $workspace, User $member)
    {
        Gate::authorize('workspace.manage', $workspace);

        abort_unless($workspace->members()->whereKey($member->id)->exists(), 404);

        $data = $request->validate([
            'role' => ['required', 'in:owner,admin,member'],
        ]);

        if ($workspace->owner_id === $member->id) {
            return back()->withErrors(['role' => 'No puedes cambiar el rol del owner.']);
        }

        $workspace->members()->updateExistingPivot($member->id, ['role' => $data['role']]);

        return back()->with('status', 'Rol actualizado.');
    }

    public function destroy(Workspace $workspace, User $member)
    {
        Gate::authorize('workspace.manage', $workspace);

        abort_unless($workspace->members()->whereKey($member->id)->exists(), 404);

        if ($workspace->owner_id === $member->id) {
            return back()->withErrors(['member' => 'No puedes eliminar al owner.']);
        }

        $workspace->members()->detach($member->id);

        return back()->with('status', 'Miembro eliminado.');
    }
}
