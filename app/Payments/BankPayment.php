<?php

namespace App\Payments;

use App\Abstractions\AbstractPayment;

class BankPayment extends AbstractPayment
{
    protected function getPaymentName(): string
    {
        return "Bank Transfer";
    }

    public function pay(int $amount): array
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException(
                "This amount must be greater than zero"
            );
        }
        return [
            "method" => $this->getPaymentName(),
            "amount" => $this->formatAmount($amount),
            "status" => "success",
            "Message" => "Payment successful via bank transfer"
        ];
    }
}
