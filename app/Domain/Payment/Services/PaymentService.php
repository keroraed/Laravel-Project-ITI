<?php

namespace App\Domain\Payment\Services;

use App\Domain\Application\Models\Application;
use App\Domain\Payment\Contracts\PaymentGatewayInterface;
use App\Domain\Payment\Models\Payment;
use App\Jobs\ProcessPayment;

class PaymentService
{
    public function gateway(string $gateway): PaymentGatewayInterface
    {
        return match ($gateway) {
            'paypal' => app(PayPalService::class),
            default => app(StripeService::class),
        };
    }

    public function initiate(Application $application, string $gateway = 'stripe', int $amount = 9900, string $currency = 'USD'): Payment
    {
        $payment = Payment::query()->create([
            'employer_id' => $application->job->employer_id,
            'application_id' => $application->id,
            'gateway' => $gateway,
            'amount' => $amount,
            'currency' => $currency,
            'status' => 'pending',
        ]);

        ProcessPayment::dispatch($payment->id);

        return $payment;
    }

    public function complete(Payment $payment): Payment
    {
        $result = $this->gateway($payment->gateway)->charge($payment->application, $payment->amount, $payment->currency);

        $payment->update([
            'gateway_transaction_id' => $result['transaction_id'],
            'status' => $result['status'],
            'paid_at' => now(),
        ]);

        return $payment->refresh();
    }
}
