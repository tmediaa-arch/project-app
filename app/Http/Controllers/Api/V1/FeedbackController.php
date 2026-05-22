<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @group ۲۳) پیشنهاد و بازخورد
 *
 * ثبتِ پیشنهادات کاربران از داخل داشبورد (آیتم #350).
 *
 * @authenticated
 */
class FeedbackController extends ApiController
{
    /** ثبتِ پیشنهاد یا گزارشِ باگ. */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kind' => ['nullable', 'in:suggestion,bug,praise'],
            'body' => ['required', 'string', 'max:2000'],
            'contact_email' => ['nullable', 'email'],
        ]);

        $id = DB::table('user_feedback')->insertGetId([
            'user_id' => auth('api')->id(),
            'kind' => $data['kind'] ?? 'suggestion',
            'body' => $data['body'],
            'contact_email' => $data['contact_email'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->created('پیشنهادِ شما ثبت شد. متشکریم.', ['id' => $id]);
    }
}
