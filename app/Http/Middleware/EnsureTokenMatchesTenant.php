<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middlewareِ تطبیقِ توکن با مستأجر.
 *
 * توکنِ JWT شاملِ claimِ `tid` (شناسهٔ مستأجرِ صادرکننده) است. این
 * middleware پس از احراز هویت، تطابقِ آن را با مستأجرِ جاری بررسی می‌کند
 * تا یک توکن نتواند روی مستأجرِ دیگری استفاده شود.
 */
class EnsureTokenMatchesTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $tokenTenantId = auth('api')->payload()->get('tid');

        abort_if(
            $tokenTenantId !== tenant('id'),
            403,
            'این توکن برای مستأجرِ دیگری صادر شده و در این میزکار معتبر نیست.',
        );

        return $next($request);
    }
}
