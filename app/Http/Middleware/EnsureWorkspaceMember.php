<?php

namespace App\Http\Middleware;

use App\Models\Workspace;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkspaceMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Workspace|null $workspace */
        $workspace = $request->route('workspace');

        if (! $workspace instanceof Workspace) {
            abort(404);
        }

        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        $membership = $workspace->members()
            ->where('user_id', $user->id)
            ->first();

        if (! $membership) {
            abort(403, 'You are not a member of this workspace.');
        }

        $role = $membership->pivot->role ?? 'member';

        TenantContext::set($workspace, $role);
        $request->attributes->set('workspaceRole', $role);

        try {
            return $next($request);
        } finally {
            TenantContext::forget();
        }
    }
}
