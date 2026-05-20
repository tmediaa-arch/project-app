<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ImportJobResource;
use App\Jobs\ProcessImportJob;
use App\Models\Tenant\ImportJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۲) ورود داده
 *
 * مهاجرتِ داده از ترلو/اکسل/CSV. ورودِ داده فقط برای مدیرِ میزکار است.
 *
 * @authenticated
 */
class ImportController extends ApiController
{
    /**
     * فهرستِ کارهای ورود
     *
     * @response 200 {"success":true,"message":"کارهای ورودِ داده.","data":[{"id":1,"type":"trello","status":"completed"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(): JsonResponse
    {
        $jobs = ImportJob::latest()->paginate(20);

        return $this->paginated('کارهای ورودِ داده.', $jobs, ImportJobResource::collection($jobs));
    }

    /**
     * ساختِ کارِ ورود
     *
     * فایلِ ورودی آپلود می‌شود و یک کارِ ورود در صفِ پردازش قرار می‌گیرد.
     *
     * @bodyParam type string required نوعِ ورود (trello/excel_tasks/csv_tasks/excel_customers). Example: excel_tasks
     * @bodyParam file file required فایلِ ورودی (json/xlsx/csv).
     * @bodyParam target_project_id integer پروژهٔ مقصد (برای ورودِ وظایف). Example: 1
     * @bodyParam column_mapping object نگاشتِ ستون‌ها.
     *
     * @response 201 {"success":true,"message":"کارِ ورود ثبت شد و در صفِ پردازش است.","data":{"id":1,"type":"excel_tasks","status":"pending"}}
     */
    public function store(Request $request): JsonResponse
    {
        abort_unless(auth('api')->user()->role === 'owner', 403, 'ورودِ داده فقط برای مدیرِ میزکار است.');

        $data = $request->validate([
            'type' => ['required', 'in:trello,excel_tasks,csv_tasks,excel_customers'],
            'file' => ['required', 'file', 'max:10240'],
            'target_project_id' => ['nullable', 'integer'],
            'column_mapping' => ['nullable', 'array'],
        ]);

        $path = $request->file('file')->store('imports', 'local');

        $job = ImportJob::create([
            'type' => $data['type'],
            'status' => 'pending',
            'source_disk' => 'local',
            'source_path' => $path,
            'target_project_id' => $data['target_project_id'] ?? null,
            'column_mapping' => $data['column_mapping'] ?? null,
            'initiated_by_user_id' => auth('api')->id(),
        ]);

        // اگر queue driver روی sync نیست، در پس‌زمینه اجرا می‌شود؛ در غیر این
        // صورت می‌توان از cronِ `php artisan import:process` استفاده کرد.
        ProcessImportJob::dispatch($job->id);

        return $this->created('کارِ ورود ثبت شد و در صفِ پردازش است.', ImportJobResource::make($job));
    }

    /**
     * نمایشِ وضعیتِ کارِ ورود
     *
     * @urlParam import_job integer required شناسهٔ کارِ ورود. Example: 1
     *
     * @response 200 {"success":true,"message":"وضعیتِ کارِ ورود.","data":{"id":1,"status":"completed","success_count":120,"error_count":3}}
     */
    public function show(ImportJob $importJob): JsonResponse
    {
        return $this->ok('وضعیتِ کارِ ورود.', ImportJobResource::make($importJob));
    }
}
