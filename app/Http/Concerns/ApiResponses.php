<?php

declare(strict_types=1);

namespace App\Http\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

/**
 * تریتِ پاسخِ استانداردِ API.
 *
 * همهٔ پاسخ‌های API از یک پوشش (envelope) یکسان پیروی می‌کنند:
 *   { "success": bool, "message": string, "data": mixed, "meta": object }
 *
 * این یکدستی، قراردادِ فرانت‌اند ↔ بک‌اند را ساده و پیش‌بینی‌پذیر می‌کند.
 */
trait ApiResponses
{
    /** پاسخِ موفق. */
    protected function ok(string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        $payload = ['success' => true, 'message' => $message];

        if (! is_null($data)) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    /** پاسخِ موفقِ ساخت (۲۰۱). */
    protected function created(string $message, mixed $data = null): JsonResponse
    {
        return $this->ok($message, $data, 201);
    }

    /** پاسخِ فهرستِ صفحه‌بندی‌شده — داده + متادیتای صفحه‌بندی. */
    protected function paginated(string $message, LengthAwarePaginator $paginator, mixed $items = null): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $items ?? $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /** پاسخِ خطا. */
    protected function fail(string $message, int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = ['success' => false, 'message' => $message];

        if (! is_null($errors)) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}
