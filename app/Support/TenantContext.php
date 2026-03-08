<?php

namespace App\Support;

use App\Models\Workspace;
use Illuminate\Support\Arr;

class TenantContext
{
    protected static ?Workspace $workspace = null;

    protected static ?string $role = null;

    public static function set(Workspace $workspace, ?string $role = null): void
    {
        self::$workspace = $workspace;
        self::$role = $role;
    }

    public static function get(): ?Workspace
    {
        return self::$workspace;
    }

    public static function id(): ?int
    {
        return self::$workspace?->id;
    }

    public static function role(): ?string
    {
        return self::$role;
    }

    public static function hasRole(string|array $roles): bool
    {
        $role = self::role();

        if ($role === null) {
            return false;
        }

        return in_array($role, Arr::wrap($roles), true);
    }

    public static function forget(): void
    {
        self::$workspace = null;
        self::$role = null;
    }
}
