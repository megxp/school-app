<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class ShareNotifications
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Share notification data with all views
        View::share('hasNotifications', session()->has('notification') || session()->has('notification_script'));
        
        // If this is an AJAX request, we'll return a JSON response with any notifications
        if ($request->ajax() || $request->wantsJson()) {
            $response = $next($request);
            
            // If we have a notification in the session, add it to the JSON response
            if (session()->has('notification')) {
                $responseData = $response->getData(true);
                $responseData['notification'] = session('notification');
                $response->setData($responseData);
            }
            
            return $response;
        }
        
        return $next($request);
    }

    /**
     * Handle tasks after the response has been sent to the browser.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Http\Response  $response
     * @return void
     */
    public function terminate($request, $response)
    {
        // Add notification script to the response if it exists in the session
        if (session()->has('notification_script')) {
            $content = $response->getContent();
            $pos = strripos($content, '</body>');
            
            if ($pos !== false) {
                $content = substr($content, 0, $pos) . 
                           session('notification_script') . 
                           substr($content, $pos);
                $response->setContent($content);
            }
        }
    }
}
