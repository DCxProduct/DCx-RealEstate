<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminPermission
{
    public function handle(Request $request, Closure $next, $requiredPermission)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin || !$admin->roleRelation) {
            abort(403, 'Access denied.');
        }

        $permissions = json_decode($admin->roleRelation->permissions, true);

        if (!is_array($permissions) || !in_array($requiredPermission, $permissions)) {
            return redirect()->route('admin.dashboard')->with('error','You do not have permission to access this route.');
            // abort(403, 'You do not have permission to access this route.');
        }

        return $next($request);
    }
}
