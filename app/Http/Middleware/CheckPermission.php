<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Unauthorized');
        }

        $allowed = match ($permission) {
            // View permissions (read-only)
            'view_warga' => $user->canViewWarga(),
            'view_keuangan' => $user->canViewKeuangan(),
            'view_surat' => $user->canViewSurat(),
            'view_ronda' => $user->canViewRonda(),
            // Manage permissions (full CRUD)
            'manage_warga' => $user->canManageWarga(),
            'manage_keuangan' => $user->canManageKeuangan(),
            'manage_surat' => $user->canManageSurat(),
            'manage_ronda' => $user->canManageRonda(),
            'approve_surat' => $user->canApproveSurat(),
            'manage_users' => $user->canManageUsers(),
            default => false,
        };

        if (!$allowed) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
