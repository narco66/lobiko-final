<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles       = Role::with('permissions')->withCount('users')->get();
        $permissions = Permission::orderBy('name')->get()->groupBy(fn($p) => explode('_', $p->name, 2)[0] ?? 'other');
        return view('admin.roles.index', compact('roles', 'permissions'));
    }
}
