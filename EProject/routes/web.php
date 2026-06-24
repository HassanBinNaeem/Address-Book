<?php


use App\Http\Controllers\Admin\ProductStockController;
use App\Http\Controllers\AddressBookController;
use App\Http\Controllers\Admin\AdminAddressController as AdminAdminAddressController;
use App\Http\Controllers\AdminAddressController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StockRefillController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\User\CheckoutController as UserCheckoutController;
use App\Http\Controllers\UserAddressController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\vendor;
use App\Models\Product;


//========USER VIEW ROUTES==========
Route::get('/', function () {
    return view('User.index');
});
Route::get('/about', function () {
    return view('User.about');
});
Route::get('/contact', function () {
    return view('User.page-contact');
});
Route::get('/404', function () {
    return view('User.page-404');
});
Route::get('/account', function () {
    return view('User.page-account');
});
Route::get('/userlogin', function () {
    return view('User.page-login-register');
});
Route::get('/cart', function () {
    return view('User.shop-cart');
});
Route::get('/checkout', function () {
    return view('User.shop-checkout');
});

Route::get('/wishlist{ $product->id }', function () {
    return view('User.shop-wishlist');
});




// ========USER CONTROLLER ROUTES==========

Route::post('/contactadmin',[UserController::class, 'contactdata']);
 Route::get('/viewcontact', [UserController::class, 'allContacts']);
Route::get('/user', [AdminController::class, 'search'])->name('user.index');

// ========ADMIN VIEW ROUTES==========
Route::get('/viewvendors', function () {
    return view('Admin.page-vendors');
});
Route::get('/viewusers', function () {
    return view('Admin.page-users');
});
Route::get('/orderdet', function () {
    return view('Admin.orderdetai');
});







// ========ADMIN CONTROLLER ROUTES==========
 Route::get('/viewusers', [AdminController::class, 'getuser'])->name('Admin.viewusers');
Route::post('/user/{id}',[AdminController::class,('deleteuser')]);

 Route::get('/viewvendors', [AdminController::class, 'getvendor'])->name('Admin.viewvendors');

Route::post('/delete/{id}',[AdminController::class,('deletevendor')]);
Route::post('/update/{id}',[AdminController::class,('updatevendor')]);







// ========VENDOR VIEW ROUTES==========

Route::get('/vendorregister', function () {
    return view('Vendor.register');
});
Route::get('/vendordashboard', function () {
    return view('Vendor.index');
});

Route::delete('/orders/{order}', [AdminController::class, 'destroy'])->name('orders.destroy');


// ========VENDOR CONTROLLER ROUTES==========
Route::post('/addvendor',[VendorController::class,('register')]);
Route::post('/vendorlogin',[VendorController::class,('customlogin')]);
Route::post('/vendorlogout', function () {
    session()->forget('vendor_id');
    return redirect('/vendorlogin')->with('success', 'Logged out successfully!');
});




// ========MIDDLEWARE==========
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {

 if(Auth::User()->role==='user')
        {

 return view('User.index');
        
        
    }
    else{

    return view('Admin.index');
    }

       
    })->name('dashboard');
   
    Route::get('/productlayout', function () {
    return view('User.productlayout');
});
  
});
 // Cart Routes
Route::get('/productlayout', [ProductController::class, 'categoryCProducts'])->middleware('auth');
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->middleware('auth');

   Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'showCart']);
    Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/add-from-wishlist', [CartController::class, 'addFromWishlist'])->name('cart.add-from-wishlist')->middleware('auth');
});

// routes/web.php
Route::group(['middleware' => ['auth']], function() {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/add/{productId}', [WishlistController::class, 'add'])->name('wishlist.add');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});


// Public route to get wishlist count
Route::get('/wishlist/count', [WishlistController::class, 'count']);
// });
// Route::middleware(['auth'])->group(function () {
//     Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
//     Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
//     Route::get('/thankyou', function () {
//         return view('User.thankyou');
//     })->name('thankyou');
// });
Route::middleware(['auth'])->group(function () {
    
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

});
//=======GOOGLE OAUTH API ROUTES==============
Route::get('/google/auth',[GoogleController::class,('googlepage')]);
Route::get('auth/google/callback',[GoogleController::class,('googlecallback')]);



//======ADMIN PRODUCT UPLOAD ROUTES=========
Route::get('/uploadproducts', [ProductController::class, 'create'])
    ->name('Admin.uploadproducts');

Route::post('/uploadproducts', [ProductController::class, 'store'])
    ->name('Admin.uploadproducts.store');

Route::put('admin/products/{product}', [ProductController::class, 'update'])
    ->name('admin.products.update');

// // Category routes


// // Product routes
// Route::prefix('admin')->group(function() {
//     Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
//     Route::post('/products', [ProductController::class, 'store'])->name('products.store');
//     // ... other product routes
// });




//======ADMIN STOCK/PRODUCT MANAGEMENT ROUTES=========
Route::prefix('admin')->group(function () {
    // Product View

    Route::post('/productstore', [ProductController::class, 'storee'])
        ->name('Admin.productsstore');
    
    // View Single Product
    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->name('Admin.product.show');
    
    // Edit Product

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('Admin.productsedit');

      //Delete Product
Route::prefix('admin')->name('admin.')->group(function () {
    Route::delete('/delproducts/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

});

// ==============WEB PRODUCT LISTING CONTROLLER ROUTES==============


Route::get('/productlayout2', [ProductController::class, 'categoryJProducts']);


 Route::get('/product', [ProductController::class, 'indexx'])
        ->name('User.productlayout');
        Route::post('/update-product-stock', [ProductController::class, 'updateStock'])->name('update.stock');

        // =================Category Routes===================

Route::get('/', [CategoryController::class, 'index'])->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

Route::post('/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('orders.updateStatus');


Route::post('/orders/{order}/send-invoice', [AdminController::class, 'sendInvoice'])->name('orders.sendInvoice');


Route::get('/viewproduct', [ProductController::class, 'index'])
        ->name('Admin.viewproduct');
       

 Route::get('/cart/load', [CartController::class, 'loadCartPartial'])->name('cart.load')->middleware('auth');
// Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');


// routes/web.php


// Address Book Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/address-book', [AddressBookController::class, 'index'])->name('address.index');
    Route::post('/address', [AddressBookController::class, 'store'])->name('address.store');
    Route::delete('/address/{id}', [AddressBookController::class, 'destroy'])->name('address.destroy');
    Route::post('/address/{id}/set-default', [AddressBookController::class, 'setDefault'])->name('address.set-default');
});

// routes/web.php

Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [AdminController::class, 'index'])->name('orders.index');
       

});


Route::middleware(['auth', 'verified'])->group(function() {
    // Sales Dashboard Routes
    Route::prefix('sales')->group(function() {
        Route::get('/', [SalesController::class, 'index'])->name('sales.dashboard');

        Route::post('/filter', [SalesController::class, 'filter'])->name('sales.filter');
    });
});
        Route::get('/buyers', [SalesController::class, 'topBuyers'])->name('sales.buyers');
        Route::get('/products', [SalesController::class, 'topProducts'])->name('sales.products');

      

    
    Route::get('addressbook', [\App\Http\Controllers\AdminController::class, 'address'])->name('admin.address-book.index');
    Route::get('addressbook/{address}', [\App\Http\Controllers\AdminController::class, 'showw'])->name('admin.address-book.show');
    Route::delete('addressbook/{address}', [\App\Http\Controllers\AdminController::class, 'destroyy'])->name('admin.address-book.destroy');


    // web.php
// Route::get('/payment/success', function () {
//     return view('user.payment_success');
// })->name('User.success');
// Remove the simple route and use the controller method
    Route::get('/order/success/{order}', [CheckoutController::class, 'thankYou'])->name('order.success');
    

    Route::get('/stripe-transactions', [StripeController::class, 'showTransactions'])->name('admin.transactions');
    Route::get('/stock-refill', [StockRefillController::class, 'index'])->name('stock-refill.index');
 
  
Route::get('/exportproducts', [SalesController::class, 'export']);
Route::get('/admin/buyers/export', [SalesController::class, 'exportBuyers'])->name('admin.buyers.export');


    // AdminAddress Book Routes

//  Route::get('/address-book', [AdminAddressController::class, 'buyerAddresses'])->name('admin.buyer.addresses');


 Route::delete('admin/address/{id}', [AdminaddressController::class, 'deleteAddress'])
         ->name('address.delete');


  


  Route::post('/whatsapp/send-request', [StockRefillController::class, 'sendRequest'])
        ->name('stock-refill.send');


           Route::get('/orders/{order}', [AdminController::class, 'show'])->name('orders.show');
           // routes/web.php
