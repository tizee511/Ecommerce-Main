<?php

namespace App\Providers;

use App\Models\GeneralSettings;
use Illuminate\Pagination\PaginationServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

        $this->app->alias('Cart', \Darryldecode\Cart\Facades\CartFacade::class);
        

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // تحميل الإعدادات — مع التحقق من وجود الجدول أولاً لتجنب أخطاء الـ migrate
        if (Schema::hasTable('general_settings')) {
            $generalSetting = GeneralSettings::first();
        } else {
            $generalSetting = null;
        }

        // مشاركة الإعدادات مع جميع الفيو
        View::composer('*', function($view) use ($generalSetting) {
            $view->with([
                'settings' => $generalSetting,
            ]);
        });
            
        
                Route::middleware(['web']) // تطبيق Middleware هنا
                ->group(base_path('routes/web.php'));
                

        Route::middleware(['web','auth', 'role:admin']) // تطبيق Middleware هنا
            ->prefix('admin')
            ->as('admin.')
            ->group(base_path('routes/admin.php'));

    }
}
