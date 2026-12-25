<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProgramsUnlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->route('section') !== 'programs') {
            return $next($request);
        }

        if ($request->session()->get('programs_unlocked')) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Для доступа к разделу нужен пароль.'], 403);
        }

        return redirect()->guest(route('programs.unlock'));
    }
}
