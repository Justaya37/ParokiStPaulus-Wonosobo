<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class AuthActivityListener
{
    /**
     * Handle user login event.
     */
    public function handleLogin(Login $event): void
    {
        if ($event->user) {
            ActivityLog::record(
                event: 'LOGIN',
                module: 'Auth',
                description: "Pengguna '{$event->user->name}' ({$event->user->email}) berhasil login ke sistem.",
                user: $event->user
            );
        }
    }

    /**
     * Handle failed login attempt event.
     */
    public function handleFailed(Failed $event): void
    {
        $email = $event->credentials['email'] ?? 'tidak diketahui';
        $user = $event->user;

        ActivityLog::record(
            event: 'LOGIN_FAILED',
            module: 'Auth',
            description: "Percobaan login gagal untuk akun email '{$email}'.",
            user: $user,
            userName: $user?->name ?? $email,
            userRole: $user?->role?->name ?? 'guest'
        );
    }

    /**
     * Handle user logout event.
     */
    public function handleLogout(Logout $event): void
    {
        if ($event->user) {
            ActivityLog::record(
                event: 'LOGOUT',
                module: 'Auth',
                description: "Pengguna '{$event->user->name}' ({$event->user->email}) keluar (logout) dari sistem.",
                user: $event->user
            );
        }
    }

    /**
     * Register listeners for subscriber.
     */
    public function subscribe(): array
    {
        return [
            Login::class => 'handleLogin',
            Failed::class => 'handleFailed',
            Logout::class => 'handleLogout',
        ];
    }
}
