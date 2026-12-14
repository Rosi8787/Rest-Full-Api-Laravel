<?php

namespace App\Services;

use InvalidArgumentException;
use App\Payments\BankPayment;
use App\Payments\EwalletPayment;

class PaymentService
{
    public function processPayment(
        string $method,
        int $amount
    ): array {
        $payment = match ($method) {
            'bank' => new BankPayment(),
            'ewallet' => new EwalletPayment(),
            default => throw new InvalidArgumentException(
                "Pembayaran tidak tersedia"
            ) 
        };
        return $payment->pay($amount);
    }
}
