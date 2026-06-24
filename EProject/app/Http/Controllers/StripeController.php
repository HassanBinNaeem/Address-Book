<?php

namespace App\Http\Controllers;



use App\Http\Controllers\Controller;
use App\Services\StripeService;

class StripeController extends Controller
{
  
    public function showTransactions(StripeService $stripeService)
{
    $payments = $stripeService->getPaymentIntents(50);

    $usdToPkrRate = 280; // Fixed exchange rate (e.g., 1 USD = 280 PKR)

    return view('admin.transactions', compact('payments', 'usdToPkrRate'));
}
}

