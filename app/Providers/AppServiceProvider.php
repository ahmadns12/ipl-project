<?php

namespace App\Providers;

use App\Models\Order;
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
        View::composer(['layouts.app', 'layouts.dashboard', 'components.navbar'], function ($view) {
            $user = auth()->user();
            $cartCount = 0;
            $sellerNewOrders = 0;

            if ($user) {
                if ($user->isBuyer()) {
                    $cartCount = (int) $user->cartItems()->sum('jumlah');
                } elseif ($user->isSeller()) {
                    $sellerNewOrders = Order::forSeller($user->id)->status('paid')->count();
                }
            }

            $view->with([
                'cartCount'       => $cartCount,
                'sellerNewOrders' => $sellerNewOrders,
            ]);
        });
    }
}
