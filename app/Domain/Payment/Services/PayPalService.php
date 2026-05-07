<?php

namespace App\Domain\Payment\Services;

use App\Domain\Application\Models\Application;
use App\Domain\Payment\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class PayPalService implements PaymentGatewayInterface
{
    public function charge(Application $application, int $amount, string $currency): array
    {
        return [
            'transaction_id' => 'paypal_'.Str::uuid()->toString(),
            'checkout_url' => config('services.paypal.orders_url', 'https://www.paypal.com/checkoutnow'),
            'status' => 'completed',
        ];
    }
}
