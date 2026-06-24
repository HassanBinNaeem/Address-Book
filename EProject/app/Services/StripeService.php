<?php namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;

class StripeService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function getPaymentIntents($limit = 50)
    {
        return PaymentIntent::all(['limit' => $limit]);
    }
}
