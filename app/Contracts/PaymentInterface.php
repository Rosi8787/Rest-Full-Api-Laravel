<?php

namespace App\Contracts;

interface PaymentInterface
{
    public function pay(int $amout):array;
}
