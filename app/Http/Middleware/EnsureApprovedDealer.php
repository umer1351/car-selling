<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApprovedDealer
{
  /**
   * @param  Closure(Request): Response  $next
   */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->isApprovedDealer()) {
            abort(403, 'Only verified dealers can access this feature.');
        }

        return $next($request);
    }
}