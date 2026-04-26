<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Concerns\ApiResponses;
use App\Http\Controllers\Controller;

/**
 * کنترلرِ پایهٔ همهٔ APIهای نسخهٔ ۱.
 *
 * تریتِ ApiResponses را فراهم می‌کند تا کنترلرهای فرزند با
 * متدهای ok()/created()/paginated()/fail() پاسخِ استاندارد بدهند.
 */
abstract class ApiController extends Controller
{
    use ApiResponses;

    /**
     * اطمینان از این‌که کاربرِ جاری «مهمان» نیست — برای اقداماتی که
     * مهمان مجاز به انجامِ آن‌ها نیست (مثلِ ساختِ پروژه/کانال/پروندهٔ
     * مشتری). نگاه کنید به §۶.۶ نقش‌ها و دسترسی‌ها.
     */
    protected function assertNotGuest(?string $message = null): void
    {
        $user = auth('api')->user();
        if ($user !== null && $user->role === 'guest') {
            abort(403, $message ?? 'این عملیات برای کاربرِ مهمان مجاز نیست.');
        }
    }
}
