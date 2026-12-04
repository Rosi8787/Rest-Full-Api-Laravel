<?php

namespace App\Payments;

use App\Abstractions\AbstractPayment;

class EwalletPayment extends AbstractPayment {
    protected function getPaymentName(): string
    {
        return "E-Wallet";
    }

    public function pay(int $amount): array{
        if ($amount <= 0) {
            throw new \InvalidArgumentException("Amount must be a positive integer");
        }

        return [
            "payment_method" => $this->getPaymentName(),
            "amount" => $this->formatAmount($amount),
            "status" => "completed",
            "message" => "Payment successful via E-Wallet"
        ];
    }
}
