<?php

 // app/Http/Controllers/AddressController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\AddressBook;


class UserAddressController extends Controller
{
    public function index()
    {
        $addresses = AddressBook::where('user_id', auth()->id())->get();
        return view('User.page-account', compact('addresses'));
    }
    
    public function create()
    {
        return view('User.page-account');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'country' => 'required',
            'cellphone' => 'required'
        ]);
        
        $address = new AddressBook($request->all());
        $address->user_id = auth()->id();
        
        // If setting as default, remove default from others
        if ($request->is_default) {
            AddressBook::where('user_id', auth()->id())->update(['is_default' => false]);
        }
        
        $address->save();
        
        return redirect()->route('User.page-account')->with('success', 'Address saved successfully');
    }
    
    public function edit(AddressBook $address)
    {
        $this->authorize('update', $address);
        return view('User.page-account', compact('address'));
    }
    
    public function update(Request $request, AddressBook $address)
    {
        $this->authorize('update', $address);
        
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'country' => 'required',
            'cellphone' => 'required'
        ]);
        
        // If setting as default, remove default from others
        if ($request->is_default) {
            AddressBook::where('user_id', auth()->id())
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }
        
        $address->update($request->all());
        
        return redirect()->route('User.page-account')->with('success', 'Address updated successfully');
    }
    
    public function destroy(AddressBook $address)
    {
        $this->authorize('delete', $address);
        $address->delete();
        return redirect()->route('User.page-account')->with('success', 'Address deleted successfully');
    }

}
