<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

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
        // Bagikan jumlah item keranjang ke semua view
        View::composer('*', function ($view) {
            $cartCount = 0;

            if (Auth::check()) {
                // Jika user login, hitung jumlah dari database
                $cart = Cart::where('user_id', Auth::id())->first();
                if ($cart) {
                    $cartCount = $cart->items()->sum('quantity');
                }
            } else {
                // Jika guest, hitung dari session
                $sessionCart = session()->get('cart', []);
                foreach ($sessionCart as $item) {
                    $cartCount += $item['quantity'];
                }
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
