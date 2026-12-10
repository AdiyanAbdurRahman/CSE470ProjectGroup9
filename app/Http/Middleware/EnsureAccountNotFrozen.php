<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountNotFrozen
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->is_frozen) {
            return redirect()->route('freeze.show')
                ->withErrors(['frozen' => 'Your account is frozen. This action is blocked until it is reactivated.']);
        }

        return $next($request);
    }
}