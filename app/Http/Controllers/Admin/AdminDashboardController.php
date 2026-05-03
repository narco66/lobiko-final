<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Spatie\Permission\Models\Role;

class AdminDashboardController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'active_users'      => User::where('email_verified_at', '!=', null)->count(),
            'total_roles'       => Role::count(),
            'recent_activities' => $this->audit->getRecentActivities(10),
        ];

        $usersPerRole = Role::withCount('users')->get();
        $recentUsers  = User::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'usersPerRole', 'recentUsers'));
    }
}
