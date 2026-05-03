<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Models\Activity;

class AuditService
{
    public function log(
        string  $event,
        string  $description,
        ?Model  $subject    = null,
        ?Model  $causer     = null,
        array   $properties = []
    ): Activity {
        $causer = $causer ?? Auth::user();

        return activity()
            ->causedBy($causer)
            ->when($subject, fn($a) => $a->performedOn($subject))
            ->withProperties(array_merge($properties, [
                'ip'         => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]))
            ->event($event)
            ->log($description);
    }

    public function logLogin(Model $user): void
    {
        $this->log(
            event:       'login',
            description: "Connexion de l'utilisateur {$user->name}",
            subject:     $user,
            causer:      $user,
        );
    }

    public function logLogout(Model $user): void
    {
        $this->log(
            event:       'logout',
            description: "Déconnexion de l'utilisateur {$user->name}",
            subject:     $user,
            causer:      $user,
        );
    }

    public function logPayment(Model $payment, string $event = 'payment'): void
    {
        $this->log(
            event:       $event,
            description: "Paiement #{$payment->id} — {$payment->amount} XAF via {$payment->gateway}",
            subject:     $payment,
            properties:  [
                'amount'   => $payment->amount,
                'gateway'  => $payment->gateway,
                'status'   => $payment->status,
            ],
        );
    }

    public function logPrescription(Model $prescription, string $event = 'prescription_created'): void
    {
        $this->log(
            event:       $event,
            description: "Prescription #{$prescription->id} créée",
            subject:     $prescription,
        );
    }

    public function logDataAccess(string $resource, int $resourceId): void
    {
        $this->log(
            event:       'data_access',
            description: "Accès aux données : {$resource} #{$resourceId}",
            properties:  ['resource' => $resource, 'resource_id' => $resourceId],
        );
    }

    public function logSensitiveAction(string $action, array $context = []): void
    {
        $user = Auth::user();
        $this->log(
            event:       'sensitive_action',
            description: "Action sensible : {$action}" . ($user ? " par {$user->name}" : ''),
            properties:  $context,
        );

        Log::channel('audit')->warning("Action sensible : {$action}", array_merge($context, [
            'user_id' => $user?->id,
            'ip'      => request()->ip(),
        ]));
    }

    public function getActivitiesFor(Model $subject, int $limit = 50)
    {
        return Activity::forSubject($subject)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getActivitiesByCauser(Model $causer, int $limit = 50)
    {
        return Activity::causedBy($causer)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getRecentActivities(int $limit = 100)
    {
        return Activity::latest()->limit($limit)->get();
    }
}
