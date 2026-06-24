<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    //
    public function charge(Request $request)
{
    Stripe::setApiKey(env('STRIPE_SECRET'));

    try {
        $paymentIntent = PaymentIntent::create([
            'amount' => $request->amount * 100, // convert Rs to paisa
            'currency' => 'pkr',
            'payment_method' => $request->payment_method,
            'confirmation_method' => 'manual',
            'confirm' => true,
            'automatic_payment_methods' => [
                'enabled' => true,
                'allow_redirects' => 'never', // <- THIS FIXES YOUR ERROR
            ],
        ]);

        return redirect()->back()->with('success', 'Payment successful!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Payment failed: ' . $e->getMessage());
    }
}
}
