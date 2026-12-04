<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use invalidArgumentException;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function pay(Request $request)
    {
        $validated = $request->validate([
            'method' => 'required|in:bank,ewallet',
            'amount' => 'required|integer|min:1'
        ]); 
        try {
            $result = $this->paymentService->processPayment(
                $validated['method'],
                $validated['amount']
            );

            return response()->json([
                'status' => true,
                'data' => $result
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
