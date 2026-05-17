<?php

namespace App\Domain\Payment\Services;

use App\Domain\Application\Models\Application;
use App\Domain\Payment\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class StripeService implements PaymentGatewayInterface
{
    public function charge(Application $application, int $amount, string $currency): array
    {
        return [
            'transaction_id' => 'stripe_'.Str::uuid()->toString(),
            'checkout_url' => config('services.stripe.checkout_url', 'https://checkout.stripe.com/'),
            'status' => 'completed',
        ];
    }
}
