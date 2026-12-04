<?php

namespace App\Abstractions;

use App\Contracts\PaymentInterface;

abstract class AbstractPayment implements PaymentInterface
{
    protected function formatAmount(int $amount): string{
        return "Rp " . number_format(
            $amount,
            0,
            ',',
            '.'
        );
    }

    abstract protected function getPaymentName(): string;
}
