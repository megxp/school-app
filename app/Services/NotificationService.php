<?php

namespace App\Services;

class NotificationService
{
    /**
     * Show a success notification
     */
    public static function success(string $message, string $title = 'Succès'): void
    {
        session()->flash('notification', [
            'type' => 'success',
            'title' => $title,
            'message' => $message,
            'icon' => 'check-circle'
        ]);
    }

    /**
     * Show an error notification
     */
    public static function error(string $message, string $title = 'Erreur'): void
    {
        session()->flash('notification', [
            'type' => 'danger',
            'title' => $title,
            'message' => $message,
            'icon' => 'exclamation-triangle'
        ]);
    }

    /**
     * Show a warning notification
     */
    public static function warning(string $message, string $title = 'Attention'): void
    {
        session()->flash('notification', [
            'type' => 'warning',
            'title' => $title,
            'message' => $message,
            'icon' => 'exclamation-circle'
        ]);
    }

    /**
     * Show an info notification
     */
    public static function info(string $message, string $title = 'Information'): void
    {
        session()->flash('notification', [
            'type' => 'info',
            'title' => $title,
            'message' => $message,
            'icon' => 'info-circle'
        ]);
    }

    /**
     * Show a toast notification via JavaScript
     */
    public static function toast(string $message, string $type = 'info', string $title = null): void
    {
        $title = $title ?? ucfirst($type);
        
        $script = "<script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof showNotification === 'function') {
                    showNotification('{$title}', '{$message}', '{$type}');
                }
            });
        </script>";
        
        session()->flash('notification_script', $script);
    }
}
