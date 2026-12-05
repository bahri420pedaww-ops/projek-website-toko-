<?php

namespace App\Providers;

use App\Models\Feedback;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.navbar', function ($view) {
            $cart = session('cart', []);
            $cartCount = is_array($cart)
                ? array_sum(array_map(function ($quantity) {
                    return max(0, (int) $quantity);
                }, $cart))
                : 0;
            $user = auth()->user();
            $orderCount = $user && $user->role === 'customer'
                ? Cache::remember('navbar.order_count.' . $user->getKey(), now()->addMinute(), function () use ($user) {
                    return $user->orders()->count();
                })
                : 0;

            $view->with([
                'cartCount' => $cartCount,
                'orderCount' => $orderCount,
            ]);
        });

        View::composer('layouts.admin', function ($view) {
            $user = auth()->user();
            $unreadFeedbacksCount = $user && $user->role === 'admin'
                ? Cache::remember('admin.unread_feedbacks_count', now()->addMinute(), function () {
                    return Feedback::where('status', 'unread')->count();
                })
                : 0;

            $view->with('unreadFeedbacksCount', $unreadFeedbacksCount);
        });
    }
}
