<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * تنظیمِ زبانِ فارسی (RTL) برای پنلِ مدیر سامانه (landlord).
 */
class SetLandlordLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('fa');

        return $next($request);
    }
}
