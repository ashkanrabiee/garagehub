<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsWorkshopOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            redirect()->route('login');
        }

        if (!auth()->user()->isOwner() && !auth()->user()->is_super_admin) {
            abort(403, 'فقط مالک تعمیرگاه اجازه دسترسی دارد');
        }

        return $next($request);
    }
}
