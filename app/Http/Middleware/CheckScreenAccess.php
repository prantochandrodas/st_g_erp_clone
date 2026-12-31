<?php

namespace App\Http\Middleware;

use App\Support\PermissionRegistry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckScreenAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Inactive ba access chara user sathe sathe logout hobe
        if (! $user->is_active || ! $user->homeUrl()) {
            Auth::logout();
            $request->session()->invalidate();
            abort_if($request->expectsJson(), 401);

            return redirect()->route('login')->withErrors(['username' => 'Apnar access bondho ache.']);
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        $permissionName = PermissionRegistry::permissionForRequest($request);

        if ($permissionName !== null) {
            abort_unless($user->checkPermissionSafe($permissionName), 403, 'Ei kajer permission apnar nei.');

            return $next($request);
        }

        $ability = $request->isMethodSafe() ? 'view' : 'edit';
        abort_unless($user->canScreen(screen_for($request->path()), $ability), 403, 'Ei kajer permission apnar nei.');

        return $next($request);
    }
}
