<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Http\Request;

class StockRefillController extends Controller
{
    public function index()
    {
        $products = Product::with(['vendor' => function($query) {
                $query->select('id', 'VendorName', 'VendorPhone');
            }])
            ->where('ProductStock', '<', 10)
            ->whereHas('vendor')
            ->orderBy('ProductStock', 'asc')
            ->get();

        return view('admin.stock-refill', compact('products'));
    }

    public static function formatWhatsAppNumber($phone)
    {
        if (empty($phone)) return null;
        
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (str_starts_with($phone, '0') && strlen($phone) === 11) {
            return '92' . substr($phone, 1); // Pakistani numbers: 03... to 923...
        } elseif (strlen($phone) === 10) {
            return '92' . $phone; // 3... to 923...
        }
        
        return (preg_match('/^[0-9]{11,12}$/', $phone)) ? $phone : null;
    }
    
}