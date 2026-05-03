<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = auth()->user();

        $redirectMap = [
            'super_admin'        => 'admin.dashboard',
            'admin_systeme'      => 'admin.dashboard',
            'admin_financier'    => 'finance.dashboard',
            'patient'            => 'patient.dashboard',
            'medecin'            => 'medecin.dashboard',
            'structure_medicale' => 'structure.dashboard',
            'laboratoire'        => 'laboratoire.dashboard',
            'pharmacie'          => 'pharmacie.dashboard',
            'assurance'          => 'assurance.dashboard',
            'agent_agree'        => 'agent.dashboard',
            'support_client'     => 'support.dashboard',
            'regulateur_sante'   => 'regulateur.dashboard',
        ];

        foreach ($redirectMap as $role => $routeName) {
            if ($user->hasRole($role) && Route::has($routeName)) {
                return redirect()->route($routeName);
            }
        }

        return redirect()->route('profile.edit')
            ->with('warning', 'Aucun tableau de bord configuré pour votre rôle. Veuillez contacter le support.');
    }
}
