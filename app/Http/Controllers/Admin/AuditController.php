<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(Request $request)
    {
        $activities = \Spatie\Activitylog\Models\Activity::with('causer', 'subject')
            ->when($request->event, fn($q) => $q->where('event', $request->event))
            ->when($request->causer_id, fn($q) => $q->where('causer_id', $request->causer_id))
            ->when($request->date_from, fn($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('created_at', '<=', $request->date_to))
            ->latest()
            ->paginate(50);

        return view('admin.audit.index', compact('activities'));
    }
}
