<?php

namespace App\Http\Controllers;

use App\Models\AddressBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressBookController extends Controller
{
    public function index()
    {
        $addresses = AddressBook::where('user_id', Auth::id())
                      ->orderBy('is_default', 'desc')
                      ->get();
        
        return view('address-book', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'email' => 'required|email',
            'cellphone' => 'required',
            'city' => 'required',
            'country' => 'required'
        ]);

        $address = AddressBook::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'address' => $request->address,
            'email' => $request->email,
            'workphone' => $request->workphone,
            'cellphone' => $request->cellphone,
            'dateofbirth' => $request->dateofbirth,
            'category' => $request->category,
            'city' => $request->city,
            'country' => $request->country,
            'remarks' => $request->remarks,
            'is_default' => $request->has('is_default')
        ]);

        if($address->is_default) {
            AddressBook::where('user_id', Auth::id())
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        return back()->with('success', 'Address saved!');
    }

    public function destroy($id)
    {
        AddressBook::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();
        
        return back()->with('success', 'Address deleted!');
    }

    public function setDefault($id)
    {
        AddressBook::where('user_id', Auth::id())
            ->update(['is_default' => false]);
        
        AddressBook::where('user_id', Auth::id())
            ->where('id', $id)
            ->update(['is_default' => true]);
        
        return back()->with('success', 'Default address updated!');
    }
}