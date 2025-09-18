<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $routeMiddleware = [
    // ... các middleware khác ...
        'admin' => \App\Http\Middleware\AdminAuthMiddleware::class, // Đổi từ 'auth.admin' thành 'admin'
    ];
}