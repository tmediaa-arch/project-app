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
}
