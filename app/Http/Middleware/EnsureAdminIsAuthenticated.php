<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $adminId = $request->session()->get('admin_id');

        if (!$adminId || !Admin::whereKey($adminId)->exists()) {
            $request->session()->forget(['admin_id', 'admin_name']);

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
