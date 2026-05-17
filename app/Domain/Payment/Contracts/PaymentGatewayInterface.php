<?php

namespace App\Domain\Payment\Contracts;

use App\Domain\Application\Models\Application;

interface PaymentGatewayInterface
{
    /** @return array{transaction_id: string, checkout_url: string, status: string} */
    public function charge(Application $application, int $amount, string $currency): array;
}
