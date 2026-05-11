<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Central\Invoice;
use App\Models\Central\Payment;
use Filament\Resources\Pages\CreateRecord;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;

    /**
     * پس از ثبتِ پرداخت، اگر مجموع پرداخت‌ها از مبلغِ فاکتور بیشتر یا برابر شد،
     * فاکتور به وضعیتِ paid می‌رود و اشتراکِ مرتبط (اگر pending باشد) فعال می‌شود.
     */
    protected function afterCreate(): void
    {
        /** @var Payment $payment */
        $payment = $this->record;
        $invoice = $payment->invoice;
        if (! $invoice instanceof Invoice) {
            return;
        }

        $sumPaid = (float) $invoice->payments()->sum('amount');
        if ($sumPaid >= (float) $invoice->amount) {
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            $sub = $invoice->subscription;
            if ($sub && $sub->status === 'pending') {
                $sub->update(['status' => 'active']);
                // اگر این پلن جدید است، آن را به‌عنوان پلنِ فعالِ مستأجر تنظیم می‌کنیم.
                $sub->tenant?->update(['plan_id' => $sub->plan_id]);
            }
        }
    }
}
