<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // Check if user has the required role
        if ($user->role !== $role) {
            // Redirect to appropriate dashboard based on user's actual role
            if ($user->role === 'system_admin') {
                return redirect()->route('admin.dashboard')->with('error', 'You do not have permission to access that page.');
            } elseif ($user->role === 'parking_admin') {
                return redirect()->route('parking-admin.dashboard')->with('error', 'You do not have permission to access that page.');
            } else {
                return redirect()->route('driver.dashboard')->with('error', 'You do not have permission to access that page.');
            }
        }

        return $next($request);
    }
}
