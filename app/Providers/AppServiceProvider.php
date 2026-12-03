<?php

namespace App\Providers;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share unread message count with the admin sidebar
        View::composer('admin.partials.sidebar', function ($view) {
            $unreadCount = 0;
            try {
                $unreadCount = ContactMessage::where('isRead', 0)->count();
            } catch (\Throwable $e) {
                $unreadCount = 0;
            }
            $view->with('unreadCount', $unreadCount);
        });
    }
}
