<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middlewareِ مسدودسازی کاربرِ مهمان از کل یک بخش.
 *
 * برای ماژول‌هایی به‌کار می‌رود که مهمان به‌هیچ‌وجه نباید آن‌ها را
 * ببیند: مانیتورینگ، دبیرخانه، نامه‌ها، CRM، Import. §۶.۶ نقش‌ها و
 * دسترسی‌ها.
 */
class BlockGuests
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('api')->user();
        if ($user !== null && $user->role === 'guest') {
            abort(403, 'این بخش برای کاربرِ مهمان قابلِ دسترسی نیست.');
        }

        return $next($request);
    }
}
