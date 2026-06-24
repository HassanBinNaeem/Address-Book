<?php

namespace App\Models;


    //
    // app/Models/Product.php
namespace App\Models;

use App\Http\Controllers\StockRefillController;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    
    // Add all fields that can be mass-assigned
    protected $fillable = [
        'ProductName',
        'ProductDescription',
        'ProductPrice',
        'ProductStock',
        'ProductImage',
        'ProductCategory',
        'ProductVendor',
        'ProductStatus'
    ];

    // Define relationships (if any)
    public function category()
    {
        return $this->belongsTo(Category::class, 'ProductCategory');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'ProductVendor');
    }
// app/Models/Product.php

public function isNew()
{
    return $this->created_at > now()->subDays(30); // "New" if created in last 30 days
}

public function hasDiscount()
{
    return $this->originalPrice > $this->ProductPrice;
}

public function discountPercentage()
{
    return round((($this->originalPrice - $this->ProductPrice) / $this->originalPrice) * 100);
}
public function cartItems()
{
    return $this->hasMany(AddToCart::class, 'ProductId');
}
    protected $appends = ['whatsapp_refill_url'];

 

    public function getWhatsappRefillUrlAttribute()
    {
        if (!$this->vendor || !$this->vendor->VendorPhone) {
            return null;
        }

        $phone = StockRefillController::formatWhatsAppNumber($this->vendor->VendorPhone);
        if (!$phone) return null;

        $message = "Hello {$this->vendor->VendorName},\n\n" .
                  "Stock Refill Request:\n\n" .
                  "Product: {$this->ProductName}\n" .
                  "Current Stock: {$this->ProductStock}\n" .
                  "Requested Quantity: " . max(30 - $this->ProductStock, 10) . "\n\n" .
                  "Please confirm availability.\n\n" .
                  "Thank you!";
                  
        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }

}
