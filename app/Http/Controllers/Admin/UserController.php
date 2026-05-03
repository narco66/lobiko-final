<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('roles')
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->role, fn($q) => $q->role($request->role))
            ->latest()
            ->paginate(20);

        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        $user->load('roles', 'permissions');
        $activities = $this->audit->getActivitiesByCauser($user, 20);
        return view('admin.users.show', compact('user', 'activities'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        $roles = Role::orderBy('name')->get();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'  => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->update(['name' => $validated['name'], 'email' => $validated['email']]);
        $user->syncRoles([$validated['role']]);

        $this->audit->log('user_updated', "Utilisateur {$user->name} modifié", $user);

        return redirect()->route('admin.users.index')->with('success', "L'utilisateur a été mis à jour.");
    }

    public function suspend(User $user)
    {
        $this->authorize('suspend', $user);
        $user->update(['suspended_at' => now()]);
        $this->audit->log('user_suspended', "Utilisateur {$user->name} suspendu", $user);
        return back()->with('success', "L'utilisateur a été suspendu.");
    }

    public function restore(User $user)
    {
        $this->authorize('restore', $user);
        $user->update(['suspended_at' => null]);
        $this->audit->log('user_restored', "Utilisateur {$user->name} réactivé", $user);
        return back()->with('success', "L'utilisateur a été réactivé.");
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $name = $user->name;
        $user->delete();
        $this->audit->log('user_deleted', "Utilisateur {$name} supprimé");
        return redirect()->route('admin.users.index')->with('success', "L'utilisateur a été supprimé.");
    }

    public function create()
    {
        $this->authorize('create', User::class);
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'role'     => ['required', 'string', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => bcrypt($validated['password']),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        $this->audit->log('user_created', "Nouvel utilisateur {$user->name} créé", $user);

        return redirect()->route('admin.users.index')->with('success', "L'utilisateur a été créé avec succès.");
    }
}
