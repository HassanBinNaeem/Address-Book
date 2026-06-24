<?php

// app/Http/Controllers/ProfileController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

use App\Models\AddressBook;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $orders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->latest()
            ->paginate(5);
            
        $addresses = AddressBook::where('user_id', $user->id)
            ->latest()
            ->get();
            
        return view('user.account', [
            'user' => $user,
            'orders' => $orders,
            'addresses' => $addresses
        ]);
    }
}