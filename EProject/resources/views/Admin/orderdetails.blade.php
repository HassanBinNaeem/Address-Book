<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!-- In head section -->
  <link rel="stylesheet" href="{{ asset('Admin/css/main.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="Admin/imgs/theme/favicon.svg">

    <!-- Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Template CSS -->
    <link href="Admin/css/main.css" rel="stylesheet" type="text/css" />
<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Round&display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            font-size: 24px;
            vertical-align: middle;
        }
        .edit-input {
    outline: 2px solid black !important;
    border: none; /* optional: removes default border */
    padding: 4px;  /* optional: adds some space inside */
    border-radius: 4px; /* optional: rounded corners */
}
.edit-input:focus {
    outline: 2px solid black !important;
}
        
    </style>
</head>

<body>
    <aside class="navbar-aside" id="offcanvas_aside">
     <div class="aside-top">
    <a href="/admindashboard" class="brand-wrap">
        <img src="../admin/imgs/theme/nl.jpg" alt="Admin Dashboard"
             style="max-width: 80px; height: 80px; display: block;">
    </a>
</div>

                <button class="btn btn-icon btn-aside-minimize">
                    <span class="material-symbols-outlined text-muted">menu_open</span>
                </button>
            </div>
        </div>
        <nav>
            <ul class="menu-aside">
                <li class="menu-item active">
                    <a class="menu-link" href="/admindashboard">
                        <span class="material-symbols-outlined icon">home</span>
                        <span class="text">Dashboard</span>
                    </a>
                </li>
                 <li class="menu-item">
                    <a class="menu-link"  href="/viewvendors">
                        <span class="material-symbols-outlined icon">store</span>
                        <span class="text">Vendors</span>
                    </a>
                </li>

                 <li class="menu-item">
                    <a class="menu-link"  href="/viewusers">
                        <span class="material-symbols-outlined icon">person</span>
                        <span class="text">Users</span>
                    </a>
                </li>
               
                <li class="menu-item has-submenu">
                    <a class="menu-link" href="/viewproducts">
                        <span class="material-symbols-outlined icon">shopping_bag</span>
                        <span class="text">Products</span>
                    </a>
                    <div class="submenu">
                          <a href="/uploadproducts">Upload Products</a>
                        <a href="/viewproduct">Manage Products</a>
                      
                    </div>
                </li>
                <li class="menu-item">
                    <a class="menu-link" href="/orders">
                        <span class="material-symbols-outlined icon">shopping_cart</span>
                        <span class="text">Orders</span>
                    </a>
                   
                </li>
                <li class="menu-item has-submenu">
                    <a class="menu-link" href="page-orders-1.html">
                        <span class="material-symbols-outlined icon">point_of_sale</span>
                        <span class="text">Sales</span>
                    </a>
                    <div class="submenu">
                        <a href="/sales">Sales Overview </a>
                       
                        <a href="/buyers">Top 10 Buyers</a>
                       <a href="/products">Top 10 Products</a>
                    </div>
</li>

                
                <li class="menu-item ">
                    <a class="menu-link" href="/stripe-transactions">
                        <span class="material-symbols-outlined icon">monetization_on</span>
                        <span class="text">Transactions</span>
                    </a>
                </li>
                 <li class="menu-item">
                    <a class="menu-link" href="/addressbook">
                        <span class="material-symbols-outlined icon">menu_book</span>
                        <span class="text">Address Book</span>
                    </a>
                </li>
                  <li class="menu-item">
                    <a class="menu-link" href="/viewcontact">
                        <span class="material-symbols-outlined icon">message</span>
                        <span class="text">Customer Inquiries</span>
                    </a>
                </li>
                <li class="menu-item ">
                    <a class="menu-link" href="/stock-refill">
                        <span class="material-symbols-outlined icon">shopping_bag</span>
                        <span class="text">Stock Refill</span>
                    </a>
                </li>
              
             
               
            
            </ul>
        </nav>
    </aside>

    <main class="main-wrap">
        <header class="main-header navbar">
            <div class="col-search">
                <form class="searchform">
                    <div class="input-group">
                        <input list="search_terms" type="text" class="form-control" placeholder="Search term">
                        <button class="btn btn-light bg" type="button">
                            <span class="material-symbols-outlined">search</span>
                        </button>
                    </div>
                    <datalist id="search_terms">
                        <option value="Cosmetics">
                        <option value="Jewellery">
                       
                    </datalist>
                </form>
            </div>

            <div class="col-nav">
                <button class="btn btn-icon btn-mobile me-auto" data-trigger="#offcanvas_aside">
                    <span class="material-symbols-outlined">apps</span>
                </button>
                <ul class="nav">
                    <li class="nav-item">
                        <a class="nav-link btn-icon" href="#">
                            <span class="material-symbols-outlined">notifications</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-icon darkmode" href="#">
                            <span class="material-symbols-outlined">nights_stay</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="requestfullscreen nav-link btn-icon">
                            <span class="material-symbols-outlined">cast</span>
                        </a>
                    </li>

                    <!-- Language Dropdown -->
                   

                    <!-- Account Dropdown -->
                   <li class="dropdown nav-item">
    <a class="dropdown-toggle nav-link btn-icon" href="#" id="dropdownAccount" data-bs-toggle="dropdown">
        <img class="img-xs rounded-circle" src="../admin/imgs/theme/nl.jpg" alt="User">
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownAccount">
        <li><a class="dropdown-item" href="/user/profile">My Profile</a></li>
      
       
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="dropdown-item" href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); this.closest('form').submit();">
                   Log Out
                </a>
            </form>
        </li>
    </ul>
</li>
</ul>
            </div>
        </header>

       <section class="content-main">
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <div>
                <h2 class="fw-bold mb-1">Order #{{ $order->order_number }}</h2>
                <p class="text-muted small">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
            </div>
<form method="POST" action="{{ route('orders.updateStatus', $order->id) }}" class="d-flex gap-2 align-items-center flex-wrap">
    @csrf
    <select name="status" class="form-select form-select-sm w-auto">
        <option disabled>Update Status</option>
        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>
    <button class="btn btn-sm btn-success">Save</button>
  
</form>

        </div>

        <!-- Order Overview Panels -->
        <div class="row g-3 mb-4">
            <!-- Customer Info -->
            <div class="col-md-4">
                <div class="card shadow-md p-3 border-0" style="height: 150px;" >
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="fw-semibold mb-2 text-muted">Customer Info</h6>
                            <p class="mb-0 small">
                                <strong>{{ $order->user->name }}</strong><br> <br> 
                                {{ $order->user->email }}<br> <br> 
                                {{ $order->address->cellphone }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('orders.sendInvoice', $order->id) }}">
    @csrf
    <button type="submit" class="btn btn-sm btn-outline-primary" title="Email Invoice">
        <i class="bi bi-envelope"></i> Email Invoice
    </button>
</form>

                        <!-- WhatsApp Dropdown -->
                        <div class="dropdown text-end" style="position: relative;z-index: 1;">
                            <button class="btn btn-sm btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fab fa-whatsapp me-1"></i> WhatsApp
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="position: absolute; z-index: 1;">
                               <li>
           <!-- Replace this in your dropdown menu items -->
<a 
    class="dropdown-item" 
    href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->address->cellphone) }}?text={{ urlencode('Hello ' . $order->user->name . ', your order #' . $order->order_number . ' has been confirmed.') }}" 
    target="_blank">
    ✅ Order Confirmation
</a>
        </li>
        <li>
            <a 
                class="dropdown-item" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', your order #' . $order->order_number . ' is out for delivery.') }}" 
                target="_blank">
                🚚 Out for Delivery
            </a>
        </li>
                                    
                                <li>
            <a 
                class="dropdown-item text-danger" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', we regret to inform you that order #' . $order->order_number . ' has been cancelled.') }}" 
                target="_blank">
                ❌ Order Cancelled
            </a>
        </li>
        <li>
            <a 
                class="dropdown-item text-success" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', your order #' . $order->order_number . ' has been successfully delivered. Thank you for shopping with us!') }}" 
                target="_blank">
                📦 Order Delivered
            </a>
        </li>
        <li>
            <a 
                class="dropdown-item text-primary" 
                href="https://wa.me/{{ $order->address->cellphone }}?text={{ urlencode('Hi ' . $order->user->name . ', we hope you’re enjoying your order #' . $order->order_number . '. We’d love to hear your feedback!') }}" 
                target="_blank">
                💬 Request Feedback
            </a>
        </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Status -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 border-0" style="height: 150px;">
                    <h6 class="fw-semibold mb-2 text-muted">Order Status</h6>
                    <p class="mb-0 small">
                        <strong>Payment:</strong> {{ ucfirst($order->payment_status) }}<br> <br>
                        <strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}<br> <br>
                        <strong>Status:</strong>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="col-md-4">
                <div class="card shadow-sm p-3 border-0" style="height: 150px;">
                    <h6 class="fw-semibold mb-2 text-muted">Shipping Address</h6>
                    <p class="mb-0 small">
                        {{ $order->address->address }}<br> <br>
                        {{ $order->address->city }}, {{ $order->address->country }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow-sm border-0 mb-4 p-3">
            <h6 class="fw-bold mb-3">Ordered Items</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('storage/' . $item->product->ProductImage) }}" width="40" height="40" class="rounded me-2">
                                    <span>{{ $item->product_name }}</span>
                                </div>
                            </td>
                            <td>PKR {{ number_format($item->price, 2) }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">PKR {{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-light">
                            <td colspan="4">
                                <div class="d-flex justify-content-end">
                                    <div class="text-end" style="max-width: 300px;">
                                        <dl class="row mb-1">
                                            <dt class="col-6">Subtotal:</dt>
                                            <dd class="col-6">PKR {{ number_format($order->subtotal, 2) }}</dd>

                                            <dt class="col-6">Shipping:</dt>
                                            <dd class="col-6">PKR {{ number_format($order->shipping, 2) }}</dd>

                                            <dt class="col-6 fw-bold">Grand Total:</dt>
                                            <dd class="col-6 fw-bold text-success">PKR {{ number_format($order->total, 2) }}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payment Info & Notes -->
        <div class="row">
            <div class="col-lg-4 offset-lg-8">
                <div class="card shadow-sm border-0 p-3 mb-3">
                    <h6 class="fw-bold mb-3">Payment Info</h6>
                    <p class="small mb-0">
                        @if($order->payment_method == 'card_payment')
                        <img src="{{ asset('assets/imgs/card-brands/2.png') }}" height="20" class="me-1"> MasterCard **** **** 4768<br>
                        @endif
                        <strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}<br> <br>
                        <strong>Status:</strong><span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>

               
            </div>
        </div>
    </div>
</section> 
    </main>
<footer class="main-footer font-xs py-3 mt-auto">
    <div class="row pb-30 pt-15">
        <div class="col-sm-6">
            <p class="text-muted mb-0">
                <strong>Address Book</strong><br>
                <a href="mailto:support@ecommerce.com">support@addressbook.com</a><br>
             
            </p>
        </div>
        <div class="col-sm-6">
            <div class="text-sm-end">
                <p class="text-muted mb-0">
                    &copy; 2025 E-Commerce Platform. All Rights Reserved.<br>
                   
                </p>
            </div>
        </div>
    </div>
</footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Use Bootstrap 5 Bundle (includes Popper) -->
     
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <!-- Other JS (your local files) -->
    <script src="Admin/js/vendors/select2.min.js"></script>
    <script src="Admin/js/vendors/perfect-scrollbar.js"></script>
    <script src="Admin/js/vendors/jquery.fullscreen.min.js"></script>
    <script src="Admin/js/vendors/chart.js"></script>
    <script src="Admin/js/main.js"></script>
    <script src="Admin/js/custom-chart.js"></script>
    <!-- Before closing body tag -->

</body>

</html>

