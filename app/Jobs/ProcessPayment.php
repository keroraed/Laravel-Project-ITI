<?php

namespace App\Jobs;

use App\Domain\Payment\Models\Payment;
use App\Domain\Payment\Services\PaymentService;
use App\Notifications\PaymentConfirmed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessPayment implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly int $paymentId) {}

    public function handle(PaymentService $payments): void
    {
        $payment = Payment::query()->with(['employer', 'application.candidate'])->findOrFail($this->paymentId);
        $payment = $payments->complete($payment);

        $payment->employer?->notify(new PaymentConfirmed($payment));
        $payment->application?->candidate?->notify(new PaymentConfirmed($payment));
    }
}
