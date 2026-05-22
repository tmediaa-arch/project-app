<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\CustomerFileResource;
use App\Models\Tenant\CustomerFile;
use App\Models\Tenant\Label;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۶) پروندهٔ مشتریان (CRM)
 *
 * مدیریتِ پرونده‌های مشتری و دادهٔ مرتبط: گزارشِ تماس، فرصتِ فروش و
 * اسنادِ مالی. این ماژول مجوزدار است.
 *
 * @authenticated
 */
class CustomerFileController extends ApiController
{
    /**
     * فهرستِ پرونده‌های مشتری
     *
     * @queryParam search string جستجو بر اساس نام/نام تجاری. Example: شرکت
     * @queryParam status string فیلتر بر اساس وضعیت (active/archived). Example: active
     *
     * @response 200 {"success":true,"message":"فهرستِ پرونده‌ها.","data":[{"id":1,"customer_name":"شرکت نمونه","status":"active"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorizeCrm();

        $files = CustomerFile::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($q) use ($request): void {
                $term = '%' . $request->string('search') . '%';
                $q->where(fn ($w) => $w->where('customer_name', 'like', $term)->orWhere('business_name', 'like', $term));
            })
            ->when($request->filled('label_id'), fn ($q) => $q->whereHas('labels', fn ($l) => $l->where('labels.id', $request->integer('label_id'))))
            ->with(['labels', 'members'])
            ->withCount(['phoneNumbers', 'salesOpportunities', 'financialDocuments'])
            ->latest()
            ->paginate(20);

        return $this->paginated('فهرستِ پرونده‌ها.', $files, CustomerFileResource::collection($files));
    }

    /**
     * ساختِ پروندهٔ مشتری
     *
     * @bodyParam customer_name string required نامِ مشتری. Example: علی محمدی
     * @bodyParam business_name string نامِ تجاری. Example: شرکت نمونه
     * @bodyParam address string آدرس.
     * @bodyParam email string ایمیل. Example: info@example.com
     * @bodyParam description string توضیحات.
     *
     * @response 201 {"success":true,"message":"پروندهٔ مشتری ساخته شد.","data":{"id":1,"customer_name":"علی محمدی"}}
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorizeCrm();

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'fax' => ['nullable', 'string', 'max:50'],
            'economic_code' => ['nullable', 'string', 'max:50'],
            'national_id' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string'],
            'phone_numbers' => ['nullable', 'array'],
            'phone_numbers.*.number' => ['required', 'string', 'max:50'],
            'phone_numbers.*.label' => ['nullable', 'string', 'max:50'],
            'ignore_duplicates' => ['nullable', 'boolean'],
        ]);

        $phones = $data['phone_numbers'] ?? [];
        unset($data['phone_numbers']);
        $ignoreDup = ! empty($data['ignore_duplicates']);
        unset($data['ignore_duplicates']);

        // هشدارِ شمارهٔ تکراری (آیتم #53) — اگر ignore_duplicates=true نیست
        if (! $ignoreDup && ! empty($phones)) {
            $numbers = array_column($phones, 'number');
            $dup = \App\Models\Tenant\PhoneNumber::whereIn('number', $numbers)
                ->with('customerFile:id,customer_name')
                ->get();
            if ($dup->isNotEmpty()) {
                return $this->fail(
                    'شمارهٔ تماس قبلاً ثبت شده: ' . $dup->pluck('customerFile.customer_name')->implode('، '),
                    409,
                );
            }
        }

        $file = CustomerFile::create([...$data, 'status' => 'active', 'creator_id' => auth('api')->id()]);

        foreach ($phones as $phone) {
            $file->phoneNumbers()->create(['number' => $phone['number'], 'label' => $phone['label'] ?? null]);
        }

        return $this->created('پروندهٔ مشتری ساخته شد.', CustomerFileResource::make($file->load('phoneNumbers')));
    }

    /**
     * تبدیلِ گزارشِ تماس به وظیفه — (آیتم #52)
     *
     * @bodyParam project_id integer required شناسهٔ پروژهٔ مقصد
     * @bodyParam due_at string تاریخِ سررسید (Y-m-d)
     */
    public function callToTask(Request $request, CustomerFile $customerFile, int $callId): JsonResponse
    {
        $this->authorizeCrm();
        $data = $request->validate([
            'project_id' => ['required', 'integer'],
            'due_at' => ['nullable', 'date'],
        ]);

        $call = \App\Models\Tenant\CallReport::where('customer_file_id', $customerFile->id)
            ->where('id', $callId)
            ->firstOrFail();

        $task = \App\Models\Tenant\Task::create([
            'project_id' => $data['project_id'],
            'title' => 'پیگیریِ تماس — ' . substr($call->subject ?: 'بدون موضوع', 0, 80),
            'description' => $call->body,
            'state' => 'unassigned',
            'creator_id' => auth('api')->id(),
            'due_at' => $data['due_at'] ?? null,
            'customer_file_id' => $customerFile->id,
        ]);

        return $this->created('گزارشِ تماس به وظیفه تبدیل شد.', [
            'task_id' => $task->id,
            'project_id' => $task->project_id,
        ]);
    }

    /**
     * نمایشِ پروندهٔ مشتری
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ پرونده.","data":{"id":1,"customer_name":"علی محمدی"}}
     */
    public function show(CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();

        return $this->ok('جزئیاتِ پرونده.', CustomerFileResource::make(
            $customerFile->load(['phoneNumbers', 'representatives', 'labels', 'members', 'creator', 'conversation'])
                ->loadCount(['callReports', 'salesOpportunities', 'financialDocuments']),
        ));
    }

    /**
     * ویرایشِ پروندهٔ مشتری
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @bodyParam customer_name string نامِ مشتری.
     * @bodyParam description string توضیحات.
     *
     * @response 200 {"success":true,"message":"پرونده به‌روزرسانی شد."}
     */
    public function update(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();

        $data = $request->validate([
            'customer_name' => ['sometimes', 'string', 'max:255'],
            'business_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address' => ['sometimes', 'nullable', 'string'],
            'email' => ['sometimes', 'nullable', 'email'],
            'description' => ['sometimes', 'nullable', 'string'],
        ]);

        $customerFile->update($data);

        return $this->ok('پرونده به‌روزرسانی شد.', CustomerFileResource::make($customerFile));
    }

    /**
     * حذفِ (آرشیوِ) پروندهٔ مشتری
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     *
     * @response 200 {"success":true,"message":"پرونده حذف شد."}
     */
    public function destroy(CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();
        $customerFile->delete();

        return $this->ok('پرونده حذف شد.');
    }

    /**
     * فهرستِ گزارش‌های تماس
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     *
     * @response 200 {"success":true,"message":"گزارش‌های تماس.","data":[{"id":1,"direction":"outbound","body":"پیگیری سفارش"}]}
     */
    public function callReports(CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();

        return $this->ok('گزارش‌های تماس.', $customerFile->callReports()->latest('called_at')->get());
    }

    /**
     * ثبتِ گزارشِ تماس
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @bodyParam direction string required جهتِ تماس (inbound/outbound). Example: outbound
     * @bodyParam body string required شرحِ تماس. Example: پیگیریِ سفارش
     * @bodyParam called_at string زمانِ تماس (ISO 8601). Example: 2026-05-18T09:00:00Z
     *
     * @response 201 {"success":true,"message":"گزارشِ تماس ثبت شد."}
     */
    public function storeCallReport(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();
        $data = $request->validate([
            'direction' => ['required', 'in:inbound,outbound'],
            'body' => ['required', 'string'],
            'called_at' => ['nullable', 'date'],
        ]);

        $report = $customerFile->callReports()->create([
            'author_id' => auth('api')->id(),
            'direction' => $data['direction'],
            'body' => $data['body'],
            'called_at' => $data['called_at'] ?? now(),
        ]);

        return $this->created('گزارشِ تماس ثبت شد.', $report);
    }

    /**
     * فهرستِ فرصت‌های فروش
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     *
     * @response 200 {"success":true,"message":"فرصت‌های فروش.","data":[{"id":1,"title":"فروشِ نسخهٔ پیشرفته","value":"50000000.00","probability":60}]}
     */
    public function opportunities(CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();

        return $this->ok('فرصت‌های فروش.', $customerFile->salesOpportunities()->latest()->get());
    }

    /**
     * ثبتِ فرصتِ فروش
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @bodyParam title string required عنوانِ فرصت. Example: فروشِ نسخهٔ پیشرفته
     * @bodyParam value number required ارزشِ اسمی. Example: 50000000
     * @bodyParam probability integer احتمالِ موفقیت (۰ تا ۱۰۰). Example: 60
     *
     * @response 201 {"success":true,"message":"فرصتِ فروش ثبت شد."}
     */
    public function storeOpportunity(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0'],
            'probability' => ['nullable', 'integer', 'min:0', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $opportunity = $customerFile->salesOpportunities()->create([
            'owner_id' => auth('api')->id(),
            'title' => $data['title'],
            'value' => $data['value'],
            'probability' => $data['probability'] ?? 0,
            'description' => $data['description'] ?? null,
        ]);

        return $this->created('فرصتِ فروش ثبت شد.', $opportunity);
    }

    /**
     * فهرستِ اسنادِ مالی
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     *
     * @response 200 {"success":true,"message":"اسنادِ مالی.","data":[{"id":1,"amount":"12000000.00","direction":"inbound","settlement_status":"definite"}]}
     */
    public function financialDocuments(CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();

        return $this->ok('اسنادِ مالی.', $customerFile->financialDocuments()->latest('document_date')->get());
    }

    /**
     * ثبتِ سندِ مالی
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @bodyParam amount number required مبلغ. Example: 12000000
     * @bodyParam direction string required جهت (inbound/outbound). Example: inbound
     * @bodyParam instrument_type string required نوعِ ابزار (cash/cheque/probable/cancellation). Example: cheque
     * @bodyParam document_date string required تاریخِ سند (YYYY-MM-DD). Example: 2026-05-18
     *
     * @response 201 {"success":true,"message":"سندِ مالی ثبت شد."}
     */
    public function storeFinancialDocument(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();
        $data = $request->validate([
            'amount' => ['required', 'numeric'],
            'direction' => ['required', 'in:inbound,outbound'],
            'instrument_type' => ['required', 'in:cash,cheque,probable,cancellation'],
            'settlement_status' => ['nullable', 'in:definite,probable,overdue'],
            'document_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $document = $customerFile->financialDocuments()->create([
            'amount' => $data['amount'],
            'direction' => $data['direction'],
            'instrument_type' => $data['instrument_type'],
            'settlement_status' => $data['settlement_status'] ?? 'probable',
            'document_date' => $data['document_date'],
            'description' => $data['description'] ?? null,
        ]);

        return $this->created('سندِ مالی ثبت شد.', $document);
    }

    /**
     * افزودنِ شمارهٔ تلفن
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @bodyParam number string required شمارهٔ تلفن. Example: 02188776655
     * @bodyParam label string برچسبِ تلفن. Example: دفتر
     *
     * @response 201 {"success":true,"message":"شمارهٔ تلفن افزوده شد."}
     */
    public function addPhone(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();
        $data = $request->validate([
            'number' => ['required', 'string', 'max:50'],
            'label' => ['nullable', 'string', 'max:50'],
        ]);

        $phone = $customerFile->phoneNumbers()->create($data);

        return $this->created('شمارهٔ تلفن افزوده شد.', [
            'id' => $phone->id, 'number' => $phone->number, 'label' => $phone->label,
        ]);
    }

    /**
     * حذفِ شمارهٔ تلفن
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @urlParam phone integer required شناسهٔ تلفن. Example: 2
     *
     * @response 200 {"success":true,"message":"شمارهٔ تلفن حذف شد."}
     */
    public function deletePhone(CustomerFile $customerFile, int $phone): JsonResponse
    {
        $this->authorizeCrm();
        $customerFile->phoneNumbers()->findOrFail($phone)->delete();

        return $this->ok('شمارهٔ تلفن حذف شد.');
    }

    /**
     * افزودنِ نماینده
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @bodyParam name string required نامِ نماینده. Example: سارا احمدی
     * @bodyParam phone string تلفنِ نماینده. Example: 09120000000
     * @bodyParam role string سمتِ نماینده. Example: مدیر خرید
     *
     * @response 201 {"success":true,"message":"نماینده افزوده شد."}
     */
    public function addRepresentative(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email'],
        ]);

        $rep = $customerFile->representatives()->create($data);

        return $this->created('نماینده افزوده شد.', [
            'id' => $rep->id, 'name' => $rep->name, 'phone' => $rep->phone, 'role' => $rep->role,
        ]);
    }

    /**
     * حذفِ نماینده
     *
     * @urlParam customer_file integer required شناسهٔ پرونده. Example: 1
     * @urlParam representative integer required شناسهٔ نماینده. Example: 2
     *
     * @response 200 {"success":true,"message":"نماینده حذف شد."}
     */
    public function deleteRepresentative(CustomerFile $customerFile, int $representative): JsonResponse
    {
        $this->authorizeCrm();
        $customerFile->representatives()->findOrFail($representative)->delete();

        return $this->ok('نماینده حذف شد.');
    }

    /**
     * فهرستِ برچسب‌های پروندهٔ مشتری (سراسری در میزکار)
     *
     * @response 200 {"success":true,"message":"برچسب‌های پرونده.","data":[{"id":1,"name":"مشتری کلیدی","color":"#e74c3c"}]}
     */
    public function labels(): JsonResponse
    {
        $this->authorizeCrm();

        $labels = Label::query()
            ->where('scope', 'customer_file')
            ->withCount(['customerFiles'])
            ->orderBy('name')
            ->get(['id', 'name', 'color']);

        return $this->ok('برچسب‌های پرونده.', $labels);
    }

    /**
     * ساختِ برچسبِ پروندهٔ تازه
     *
     * @bodyParam name string required عنوانِ برچسب. Example: مشتری کلیدی
     * @bodyParam color string رنگِ HEX. Example: #e74c3c
     *
     * @response 201 {"success":true,"message":"برچسب ساخته شد.","data":{"id":1,"name":"مشتری کلیدی","color":"#e74c3c"}}
     */
    public function storeLabel(Request $request): JsonResponse
    {
        $this->authorizeCrm();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:32'],
        ]);

        $label = Label::create([
            'name' => $data['name'],
            'color' => $data['color'] ?? '#64748b',
            'scope' => 'customer_file',
            'owner_id' => null,
        ]);

        return $this->created('برچسب ساخته شد.', $label->only(['id', 'name', 'color']));
    }

    /**
     * ویرایشِ برچسب
     *
     * @urlParam label integer required شناسهٔ برچسب. Example: 1
     */
    public function updateLabel(Request $request, Label $label): JsonResponse
    {
        $this->authorizeCrm();
        abort_unless($label->scope === 'customer_file', 404, 'برچسبِ پروندهٔ مشتری یافت نشد.');

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'color' => ['sometimes', 'string', 'max:32'],
        ]);

        $label->update($data);

        return $this->ok('برچسب به‌روزرسانی شد.', $label->only(['id', 'name', 'color']));
    }

    /**
     * حذفِ برچسب
     *
     * @urlParam label integer required شناسهٔ برچسب. Example: 1
     */
    public function destroyLabel(Label $label): JsonResponse
    {
        $this->authorizeCrm();
        abort_unless($label->scope === 'customer_file', 404, 'برچسبِ پروندهٔ مشتری یافت نشد.');

        $label->delete();

        return $this->ok('برچسب حذف شد.');
    }

    /**
     * اتصالِ برچسب به پروندهٔ مشتری
     *
     * @urlParam customerFile integer required شناسهٔ پرونده. Example: 1
     * @bodyParam label_id integer required شناسهٔ برچسب. Example: 2
     */
    public function attachLabel(Request $request, CustomerFile $customerFile): JsonResponse
    {
        $this->authorizeCrm();

        $data = $request->validate(['label_id' => ['required', 'integer']]);
        $label = Label::where('scope', 'customer_file')->findOrFail($data['label_id']);

        $customerFile->labels()->syncWithoutDetaching([$label->id]);

        return $this->ok('برچسب به پرونده افزوده شد.');
    }

    /**
     * حذفِ اتصالِ برچسب از پرونده
     *
     * @urlParam customerFile integer required شناسهٔ پرونده. Example: 1
     * @urlParam label integer required شناسهٔ برچسب. Example: 2
     */
    public function detachLabel(CustomerFile $customerFile, int $label): JsonResponse
    {
        $this->authorizeCrm();
        $customerFile->labels()->detach($label);

        return $this->ok('برچسب از پرونده حذف شد.');
    }

    /** بررسیِ مجوزِ دسترسی به ماژولِ CRM. */
    private function authorizeCrm(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('crm');

        abort_unless($allowed, 403, 'برای دسترسی به پروندهٔ مشتریان مجوز ندارید.');
    }

    /** پیوست فایل به فرصت فروش (آیتم #162). */
    public function attachToOpportunity(Request $request, CustomerFile $customerFile, int $opportunityId): JsonResponse
    {
        $this->authorizeCrm();
        $request->validate(['file' => ['required', 'file', 'max:20480']]);
        $opp = \App\Models\Tenant\SalesOpportunity::where('customer_file_id', $customerFile->id)
            ->where('id', $opportunityId)
            ->firstOrFail();

        $file = $request->file('file');
        $path = $file->store('crm-opportunity', 'public');
        $att = \App\Models\Tenant\Attachment::create([
            'attachable_type' => \App\Models\Tenant\SalesOpportunity::class,
            'attachable_id' => $opp->id,
            'uploader_id' => auth('api')->id(),
            'disk' => 'public',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
        ]);

        return $this->created('ضمیمه افزوده شد.', ['id' => $att->id, 'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($path)]);
    }

    /** پیوست فایل به سندِ مالی (آیتم #180). */
    public function attachToFinancialDocument(Request $request, CustomerFile $customerFile, int $documentId): JsonResponse
    {
        $this->authorizeCrm();
        $request->validate(['file' => ['required', 'file', 'max:20480']]);
        $doc = \App\Models\Tenant\FinancialDocument::where('customer_file_id', $customerFile->id)
            ->where('id', $documentId)
            ->firstOrFail();

        $file = $request->file('file');
        $path = $file->store('crm-financial', 'public');
        $att = \App\Models\Tenant\Attachment::create([
            'attachable_type' => \App\Models\Tenant\FinancialDocument::class,
            'attachable_id' => $doc->id,
            'uploader_id' => auth('api')->id(),
            'disk' => 'public',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
        ]);

        return $this->created('ضمیمه افزوده شد.', ['id' => $att->id, 'url' => \Illuminate\Support\Facades\Storage::disk('public')->url($path)]);
    }

    /** کپیِ وظیفه در پروندهٔ مشتری (آیتم #71). */
    public function copyTask(Request $request, CustomerFile $customerFile, int $taskId): JsonResponse
    {
        $this->authorizeCrm();
        $original = \App\Models\Tenant\Task::where('customer_file_id', $customerFile->id)
            ->where('id', $taskId)
            ->firstOrFail();

        $copy = $original->replicate(['id', 'created_at', 'updated_at', 'completed_at']);
        $copy->title = $original->title . ' (کپی)';
        $copy->state = 'unassigned';
        $copy->save();

        return $this->created('وظیفه کپی شد.', ['task_id' => $copy->id]);
    }

    /** اسنادِ مالیِ معوقه (overdue) — آیتم #106. */
    public function overdueFinancialDocs(): JsonResponse
    {
        $this->authorizeCrm();
        $rows = \App\Models\Tenant\FinancialDocument::query()
            ->where('direction', 'inbound')
            ->where('settlement_status', 'probable')
            ->whereDate('document_date', '<', now())
            ->with('customerFile:id,customer_name')
            ->latest('document_date')
            ->get();

        return $this->ok('اسنادِ معوقه.', $rows);
    }

    /** نمای سالانهٔ اسناد مالی (آیتم #169). */
    public function financialYearly(): JsonResponse
    {
        $this->authorizeCrm();
        $rows = \App\Models\Tenant\FinancialDocument::query()
            ->selectRaw('YEAR(document_date) as year, direction, settlement_status, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('year', 'direction', 'settlement_status')
            ->orderByDesc('year')
            ->get();

        return $this->ok('گزارشِ سالانه.', $rows);
    }

    /** پیش‌بینی درآمد (آیتم #290). */
    public function incomeForecast(): JsonResponse
    {
        $this->authorizeCrm();

        $opportunityRevenue = \App\Models\Tenant\SalesOpportunity::query()
            ->selectRaw('SUM(value * probability / 100) as expected')
            ->value('expected') ?? 0;

        $pendingInflow = \App\Models\Tenant\FinancialDocument::query()
            ->where('direction', 'inbound')
            ->where('settlement_status', 'probable')
            ->where('document_date', '>=', now()->toDateString())
            ->sum('amount');

        $pendingOutflow = \App\Models\Tenant\FinancialDocument::query()
            ->where('direction', 'outbound')
            ->where('settlement_status', 'probable')
            ->where('document_date', '>=', now()->toDateString())
            ->sum('amount');

        return $this->ok('پیش‌بینیِ مالی.', [
            'expected_opportunity_revenue' => (float) $opportunityRevenue,
            'pending_inflow' => (float) $pendingInflow,
            'pending_outflow' => (float) $pendingOutflow,
            'net' => (float) ($opportunityRevenue + $pendingInflow - $pendingOutflow),
        ]);
    }

    /** علامت‌گذاریِ سند مالی به‌عنوانِ «باطل» (آیتم #70). */
    public function voidFinancialDocument(CustomerFile $customerFile, int $documentId): JsonResponse
    {
        $this->authorizeCrm();
        $doc = \App\Models\Tenant\FinancialDocument::where('customer_file_id', $customerFile->id)
            ->where('id', $documentId)
            ->firstOrFail();
        $doc->update(['settlement_status' => 'voided']);

        return $this->ok('سند باطل شد.');
    }
}
