<?php

namespace App\Http\Middleware;

use Closure;

class CheckOrganizationStep
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        if(!$user->profile_complete) {
            return to_route('user.data');
        }
        
        $step = (int) $request->route('step');

        $organization = myOrganization();
        $organizationStep = ($organization?->step ?? 0) + 1;
        
        if ($step > 1 && $step > $organizationStep) {

            return redirect()->route('user.organization.step', [
                'step' => $organizationStep
            ]);
        }

        if(($organization?->step ?? 0) == 4) {
            return to_route('user.home');
        }

        return $next($request);
    }
}
