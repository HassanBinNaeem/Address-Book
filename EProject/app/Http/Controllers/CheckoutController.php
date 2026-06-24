<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\AddressBook;
use App\Models\addtocart;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;

class CheckoutController extends Controller
{
        public function show()
    {
        $cartItems = addtocart::with('product')->where('UserId', auth()->id())->get();
        $addresses = AddressBook::where('user_id', auth()->id())->get();
        
        $subtotal = $cartItems->sum('TotalPrice');
        $shipping = $subtotal * 0.05; // 5% shipping
        $total = $subtotal + $shipping;

        return view('User.shop-checkout', compact('cartItems', 'addresses', 'subtotal', 'shipping', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'selected_address' => 'required|exists:address_books,id,user_id,' . auth()->id(),
            'payment_method' => 'required|in:cash_on_delivery,card_payment',
        ]);

        $cartItems = addtocart::with('product')->where('UserId', auth()->id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum('TotalPrice');
        $shipping = $subtotal * 0.05;
        $total = $subtotal + $shipping;

        // Create order first
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'address_id' => $request->selected_address,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        // Add order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'product_name' => $item->product->ProductName,
                'price' => $item->product->ProductPrice,
                'quantity' => $item->Quantity,
                'total' => $item->TotalPrice,
            ]);
        }

        // Handle payment
        if ($request->payment_method === 'card_payment') {
            try {
                Stripe::setApiKey(config('services.stripe.secret'));

                $paymentIntent = PaymentIntent::create([
                    'amount' => $total * 100,
                    'currency' => 'pkr',
                    'payment_method' => $request->payment_method_id,
                    'confirmation_method' => 'manual',
                    'confirm' => true,
                    'metadata' => ['order_id' => $order->id],
                    'return_url' => route('order.success', ['order' => $order->id]),
                ]);

                if ($paymentIntent->status === 'requires_action') {
                    // For 3D Secure payments
                    return [
                        'requires_action' => true,
                        'payment_intent_client_secret' => $paymentIntent->client_secret
                    ];
                } 
                elseif ($paymentIntent->status === 'succeeded') {
                    $order->update(['payment_status' => 'paid']);
                    addtocart::where('UserId', auth()->id())->delete();
                    return redirect()->route('order.success', ['order' => $order->id]);
                }
                else {
                    throw new \Exception('Payment failed');
                }

            } catch (ApiErrorException $e) {
                // Log error and inform user
                return redirect()->back()->with('error', $e->getMessage());
            }
        }

        // For cash on delivery
        addtocart::where('UserId', auth()->id())->delete();
        return redirect()->route('order.success', ['order' => $order->id]);
    }

    public function thankYou(Order $order)
    {
        if (auth()->id() !== $order->user_id) {
            abort(403);
        }

        $order->load(['items.product', 'address']);
        return view('User.payment_success', compact('order'));
    }
}