<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // সব view-এ categories পাঠানো হবে
        $categories = Product::select('category_id')
                             ->distinct()
                             ->get();

        View::share('categories', $categories);
    }
}
