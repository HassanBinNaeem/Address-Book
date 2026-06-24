<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use App\Models\vendor;
use App\Mail\OrderInvoiceMail;
use App\Models\AddressBook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;



class AdminController extends Controller
{
    //View Users Function
    public function getuser() {
    $r = User::where('role', 'user')->get(); 
     return view('Admin.page-users',compact('r'));
    }
    //Delete User
    public function deleteuser($id)
{
$deleteuser = User::find($id);
$deleteuser->delete();
return redirect()->back();

}
public function search(Request $request)
{
    $search = $request->get('search');
    $query = User::query();

    if ($search) {
        $query->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%");
    }

    $r = $query->get(); // or paginate() if you want pagination

    return view('admin.page-users', compact('r'));
}


 //View and update,delete Vendor Function
 
    public function getvendor() {
    $r = vendor::get() ;
     return view('Admin.page-vendors',compact('r'));
    }public function deletevendor($id)
{
    $vendor = vendor::findOrFail($id);

    $message = "Hello {$vendor->VendorName}, your vendor account has been rejected. Please contact support for details.";
    $phone = preg_replace('/[^0-9]/', '', $vendor->VendorPhone); // sanitize phone number
    $encodedMessage = urlencode($message);

    $vendor->delete();

    return redirect("https://wa.me/{$phone}?text={$encodedMessage}");
}


public function updatevendor($id)
{
    $vendor = vendor::findOrFail($id);
    $vendor->VendorStatus = 'Approved';
    $vendor->save();

    $message = "Hello {$vendor->VendorName}, your vendor account has been approved. Welcome aboard!";
    $phone = preg_replace('/[^0-9]/', '', $vendor->VendorPhone); // sanitize phone number
    $encodedMessage = urlencode($message);

    return redirect("https://wa.me/{$phone}?text={$encodedMessage}");
}


// In your CheckoutController or a new OrderController
public function index()
{
    $orders = Order::with(['items', 'address', 'user']) // Load user too if needed
                ->latest()
                ->get();

    return view('Admin.orders', compact('orders'));
}

   public function show(Order $order)
{
    $order->load(['items.product', 'address', 'user']); // Eager load relationships
     $addresses = AddressBook::with('user')->latest()->paginate(10);
       $address = AddressBook::with('user')->latest()->paginate(10);
    return view('admin.orderdetails', compact('order','address','addresses')); // Return the view
}


public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,completed,cancelled',
    ]);

    $order->status = $request->status;
    $order->save();

    return redirect()->back()->with('success', 'Order status updated successfully.');
}


public function sendInvoice(Order $order)
{
    Mail::to($order->user->email)->send(new OrderInvoiceMail($order));

    return back()->with('success', 'Invoice emailed to customer successfully.');
}
public function destroy(Order $order)
{
    try {
        // Delete associated order items first
        $order->items()->delete();
        
        // Then delete the order
        $order->delete();
        
        return back()->with('success', 'Order deleted successfully');
    } catch (\Exception $e) {
        return back()->with('error', 'Error deleting order: ' . $e->getMessage());
    }
}



    public function address()
    {
        $addresses = AddressBook::with('user')->latest()->paginate(10);
        return view('admin.addressbook', compact('addresses'));
    }

    public function showw(AddressBook $address)
    {
         $address = AddressBook::with('user')->latest()->paginate(10);
        return view('admin.addressbook', compact('address'));
    }

    public function destroyy(AddressBook $address)
    {
        $address->delete();
        return redirect()->route('admin.addressbook')
            ->with('success', 'Address deleted successfully');
    }



}

