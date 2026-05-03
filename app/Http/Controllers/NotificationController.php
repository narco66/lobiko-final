<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function index(Request $request)
    {
        $notifications = $this->notificationService->getAll(auth()->user());
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(string $id)
    {
        $this->notificationService->markAsRead(auth()->user(), $id);
        return back()->with('success', 'Notification marquée comme lue.');
    }

    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead(auth()->user());
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }

    public function destroy(string $id)
    {
        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->delete();
        }
        return back()->with('success', 'Notification supprimée.');
    }
}
