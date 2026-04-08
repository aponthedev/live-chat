<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class CheckStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = auth()->user();
            if ($user->status  && $user->ev  && $user->sv  && $user->tv) {
                // organization suspend checking
                if($user->organization?->is_suspended) {
                    if($user->has_organization && in_array(request()->route()->getName(), $this->suspendedAllowRoutes())) {
                        return $next($request);
                    }
                    return to_route('user.suspended');
                }
                return $next($request);
            } else {
                if ($request->is('api/*')) {
                    $notify[] = 'You need to verify your account first. Please logout and re-login';
                    return response()->json([
                        'remark'=>'unverified',
                        'status'=>'error',
                        'message'=>['error'=>$notify],
                        'data'=>[
                            'user'=>$user
                        ],
                    ]);
                }else{
                    return to_route('user.authorization');
                }
            }
        }
        abort(403);
    }


    private function suspendedAllowRoutes() {
        return [
            'user.deposit.index',
            'user.deposit.insert',
            'user.deposit.quick',
            'user.deposit.confirm',
            'user.deposit.history',
            'user.transactions',
            'user.ticket.index',
            'user.ticket.open',
            'user.ticket.store',
            'user.ticket.view',
            'user.ticket.reply',
            'user.ticket.close',
            'user.ticket.download',
            'user.pricing.plan.subscribe',
        ];
    }

}
