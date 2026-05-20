<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    | الوکام — وب‌سرویسِ تماسِ صوتی/تصویری.
    | تماس‌ها بیرون از اپلیکیشن و روی دامنهٔ الوکام اجرا می‌شوند.
    | اعتبارنامه‌ها باید در .env تنظیم شوند.
    */
    'alocom' => [
        'base_url' => env('ALOCOM_BASE_URL', 'https://pnlapi.alocom.co'),
        'username' => env('ALOCOM_USERNAME'),
        'password' => env('ALOCOM_PASSWORD'),
        'agent_service_id' => env('ALOCOM_AGENT_SERVICE_ID'),
    ],

    /*
    | کاوه‌نگار — درگاهِ پیامکِ احراز هویت (متدِ Verify Lookup).
    | الگوهای پیامک باید پیش‌تر در پنلِ کاوه‌نگار تعریف و تأیید شده باشند؛
    | هر مقصودِ OTP (ورودِ دومرحله‌ای / بازیابیِ رمز / تغییرِ شماره) به نامِ
    | یکی از الگوها نگاشت می‌شود.
    */
    'kavenegar' => [
        'api_key' => env('KAVENEGAR_API_KEY'),
        'base_url' => env('KAVENEGAR_BASE_URL', 'https://api.kavenegar.com'),
        'timeout' => env('KAVENEGAR_TIMEOUT', 10),
        'templates' => [
            'login_2fa' => env('KAVENEGAR_TEMPLATE_LOGIN_2FA', 'verify'),
            'password_reset' => env('KAVENEGAR_TEMPLATE_PASSWORD_RESET', 'verify'),
            'mobile_change' => env('KAVENEGAR_TEMPLATE_MOBILE_CHANGE', 'verify'),
            // الگوی اطلاع‌رسانیِ ورودِ موفق — %token = تاریخ، %token2 = زمان
            'login_notice' => env('KAVENEGAR_TEMPLATE_LOGIN_NOTICE', 'login-notice'),
        ],
    ],

];
