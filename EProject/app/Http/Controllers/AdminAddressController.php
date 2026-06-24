<?php

namespace App\Http\Controllers;

use App\Models\AddressBook;
use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\UserAddressesExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminAddressController extends Controller
{


public function userAddressList()
{
 return view('admin.addressbook');
}

public function fetchUserAddresses(Request $request)
{
 $users = User::whereHas('addressBooks') ->with('addressBooks')
->get();

 return response()->json([
 'users' => $users
 ]);
}

public function updateAddress(Request $request, $id)
{
 $address = AddressBook::findOrFail($id);
$address->update($request->only(['name', 'city', 'remarks']));
return response()->json(['success' => true]);
}

public function deleteAddress($id)
{
    $address = AddressBook::findOrFail($id);
    $address->delete();
    
   return redirect()->back()->with('success', 'Address deleted successfully!');
}

public function exportUserAddresses($userId)
{
 $user = User::with('addressBooks')->findOrFail($userId);
//  return Excel::download(new UserAddressesExport($user), 'addresses-' . $user->id . '.xlsx');
}

}
