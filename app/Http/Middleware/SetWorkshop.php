<?php

namespace App\Http\Middleware;

use App\Models\Workshop;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetWorkshop
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && !auth()->user()->is_super_admin) {
            $workshopId = Session::get('current_workshop_id');

            if ($workshopId) {
                $workshop = Workshop::where('id', $workshopId)
                    ->where('is_active', true)
                    ->first();

                if ($workshop && auth()->user()->workshops()->where('workshops.id', $workshop->id)->exists()) {
                    view()->share('currentWorkshop', $workshop);
                    app()->instance('currentWorkshop', $workshop);
                } else {
                    Session::forget('current_workshop_id');
                }
            }

            if (!Session::has('current_workshop_id')) {
                $workshop = auth()->user()->currentWorkshop();

                if ($workshop) {
                    Session::put('current_workshop_id', $workshop->id);
                    view()->share('currentWorkshop', $workshop);
                    app()->instance('currentWorkshop', $workshop);
                }
            }
        }

        return $next($request);
    }
}
