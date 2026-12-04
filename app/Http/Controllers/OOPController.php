<?php

namespace App\Http\Controllers;

use App\Models\OOP;
use Illuminate\Http\Request;
use App\Illuminate\Http\Invalid;
use InvalidArgumentException;

// consep dasar class dan object

class Product
{
    public string $name;
    public int $price; 

    public function __construct(string $name, int $price)
    {
        $this->name = $name;
        $this->price = $price;
    }

    public function getPrice()
    {
        return $this->price;
    }
}
$product = new Product("laptop", 20000);

echo $product->getPrice();



// Encapsulation

class product
{
    private int $stock = 0;

    public function addStock(int $amount)
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException(
                "jumblah harus lebih dari nol"
            );
        }

        $this->stock += $amount;
    }

    public function getStock(): int
    {
        return $this->stock;
    }
}


// Inheritance

class BaseService
{
    public function formatPrice(int $price): string
    {
        return "Rp " . number_format($price, 0, ',', '.');
    }
}

class ProductService extends BaseService
{
    public function showPrice(): string
    {
        return $this->formatPrice(150000);
    }
}


// Polymorphism

interface PaymentMethod
{
    public function pay(int $amount): string;
}

class BankPayment implements PaymentMethod
{
    public function pay(int  $amount): string
    {
        return "pembayaran bank :" . $amount;
    }
}

class EwalletPayment implements PaymentMethod
{
    public function pay(int $amount): string
    {

        return "Pembayaran e-wallet: " . $amount;
    }
}
