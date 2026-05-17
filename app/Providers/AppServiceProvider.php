<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Cart;
use App\Models\CartItem;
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


    public function boot()
    {
        View::composer('*', function ($view) {
            $sessionId = session()->getId();

            $cart = Cart::where('session_id', $sessionId)->first();

            $count = 0;

            if ($cart) {
                $count = CartItem::where('cart_id', $cart->id)->sum('quantity');
            }

            $view->with('cartCount', $count);
        });
    }
}
