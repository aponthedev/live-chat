<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckWidgetRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $visitorUID = $request->visitorUID ?? $request->header('X-Visitor-UID');
        if (!$visitorUID) {
            return response()->json([
                'error' => 'Visitor UID missing'
                ], 403);
        }

        if(request()->is('api/chat/pusher/auth/*')) {
            return $next($request);
        }

        // Check referer domain
        $referer = $request->header('referer');
        $origin = $request->header('origin');
        $domain = [];

        if ($referer) {
            $host = parse_url($referer, PHP_URL_HOST); // extract domain
            $domain[] = preg_replace('/^www\./', '', $host);
        }
        if ($origin) {
            $host = parse_url($origin, PHP_URL_HOST); // extract domain
            $domain[] = preg_replace('/^www\./', '', $host);
        }

        if (!$referer && !$origin) {
            return response()->json([
                'error' => 'Domain not allowed'
            ], 403);
        }

        $fullRoute = route('home');
        $mainHost = parse_url($fullRoute, PHP_URL_HOST);

        $visitor = Visitor::with('organization')->where('uid', $visitorUID)->first();
        $hostError = false;
        if (!$visitor || (!in_array($visitor->organization?->domain, $domain))) {
            if(!$visitor || !in_array($mainHost, $domain)) {
                $hostError = true;
            }
        }


        if($hostError) {
            return response()->json([
                'error' => 'Invalid Host'
            ], 403);
        }

        // Append visitor to request data
        $request->merge(['visitor' => $visitor]);

        updateVisitorActivityTime($visitor);

        return $next($request);
    }
}
