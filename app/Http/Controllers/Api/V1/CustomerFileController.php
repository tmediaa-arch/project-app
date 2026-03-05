<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\CustomerFileResource;
use App\Models\Tenant\CustomerFile;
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
            'description' => ['nullable', 'string'],
        ]);

        $file = CustomerFile::create([...$data, 'status' => 'active', 'creator_id' => auth('api')->id()]);

        return $this->created('پروندهٔ مشتری ساخته شد.', CustomerFileResource::make($file));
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
            $customerFile->load('phoneNumbers', 'representatives'),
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

    /** بررسیِ مجوزِ دسترسی به ماژولِ CRM. */
    private function authorizeCrm(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('crm');

        abort_unless($allowed, 403, 'برای دسترسی به پروندهٔ مشتریان مجوز ندارید.');
    }
}
