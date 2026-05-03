<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

class NotificationService
{
    public function send(User $user, Notification $notification): void
    {
        $user->notify($notification);
    }

    public function sendToMany(iterable $users, Notification $notification): void
    {
        NotificationFacade::send($users, $notification);
    }

    public function sendToRole(string $role, Notification $notification): void
    {
        $users = User::role($role)->get();
        NotificationFacade::send($users, $notification);
    }

    public function sendToRoles(array $roles, Notification $notification): void
    {
        $users = User::role($roles)->get();
        NotificationFacade::send($users, $notification);
    }

    public function markAllAsRead(User $user): int
    {
        return $user->unreadNotifications()->update(['read_at' => now()]);
    }

    public function markAsRead(User $user, string $notificationId): bool
    {
        $notification = $user->notifications()->find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            return true;
        }
        return false;
    }

    public function getUnread(User $user, int $limit = 20)
    {
        return $user->unreadNotifications()->latest()->limit($limit)->get();
    }

    public function getAll(User $user, int $perPage = 20)
    {
        return $user->notifications()->latest()->paginate($perPage);
    }

    public function deleteRead(User $user): int
    {
        return $user->readNotifications()->delete();
    }

    public function unreadCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }
}
