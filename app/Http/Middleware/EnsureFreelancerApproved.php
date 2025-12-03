<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFreelancerApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || ! $user->isFreelancer()) {
            return response()->json(['message' => 'Forbidden. Freelancer only.'], 403);
        }

        if ($user->status !== 'approved') {
            return response()->json(['message' => 'Your freelancer account is not approved.'], 403);
        }

        return $next($request);
    }
}
