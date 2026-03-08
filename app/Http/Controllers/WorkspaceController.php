<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    public function create(Request $request)
    {
        $workspaces = $request->user()
            ->workspaces()
            ->orderBy('name')
            ->get();

        return view('workspaces.create', [
            'workspaces' => $workspaces,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $workspace = Workspace::create([
            'name' => $data['name'],
            'slug' => $this->generateSlug($data['name']),
            'owner_id' => Auth::id(),
        ]);

        return redirect()->route('workspaces.dashboard', $workspace)
            ->with('status', 'Workspace creado correctamente.');
    }

    protected function generateSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base ?: 'workspace';
        $i = 1;

        while (Workspace::where('slug', $slug)->exists()) {
            $slug = ($base ?: 'workspace').'-'.$i;
            $i++;
        }

        return $slug;
    }
}
