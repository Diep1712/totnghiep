<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// Đảm bảo bạn đã thêm dòng này
use Illuminate\Support\Facades\URL;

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
        // Đảm bảo bạn có đoạn mã này trong hàm boot()
        // Bạn có thể tạm thời bỏ if() để chắc chắn nó luôn chạy khi dùng ngrok
        URL::forceScheme('https');
    }
}