<?php

use App\Services\NotificationService;

if (! function_exists('notify')) {
    /**
     * Get the notification service instance or call a method on it.
     *
     * @param  string|null  $method
     * @param  array  $parameters
     * @return mixed|\App\Services\NotificationService
     */
    function notify($method = null, $parameters = [])
    {
        $notification = app('notification');

        if (is_null($method)) {
            return $notification;
        }

        return $notification->$method(...$parameters);
    }
}
