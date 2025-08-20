<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use DB;
use Illuminate\Pagination\Paginator;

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
        //pagination problem
        Paginator::useBootstrap();
        $settings=DB::table('websettings')->first();
        $payment_gate=DB::table('payments_gateway')->first();
        $maincategory=DB::table('categories')->limit(9)->get();
        $catwise=DB::table('categories')->get();
        $subcategory=DB::table('subcategories')->get();
        $childcategory=DB::table('childcategories')->get();
        $childcatwise=DB::table('childcategories')->get();
        $bysize=DB::table('products')->get();
        $seo=DB::table('seos')->first(); 
        view()->share('seo',$seo); 
        view()->share('setting',$settings);
        view()->share('payment_gate',$payment_gate);
        view()->share('maincategory',$maincategory);
        view()->share('catwise',$catwise);
        view()->share('subcategory',$subcategory);
        view()->share('childcategory',$childcategory);
        view()->share('childcatwise',$childcatwise);
        view()->share('bysize',$bysize);
    }
}
