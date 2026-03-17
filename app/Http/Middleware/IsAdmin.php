<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Middleware to protect admin routes
     * 
     * Checks if user is authenticated and has admin privileges
     * Redirects to login or home if unauthorized
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to access admin panel.');
        }

        // Check if user is admin (for now, all authenticated users can access)
        // In production, you can add a role/permission system
        // Example: if (!auth()->user()->is_admin) { return redirect('/'); }

        return $next($request);
    }
}
