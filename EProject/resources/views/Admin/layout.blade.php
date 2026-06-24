<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<!-- In head section -->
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
        <img src="assets/imgs/banner/log.jpg" alt="Admin Dashboard"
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
        <img class="img-xs rounded-circle" src="assets/imgs/banner/log.jpg" alt="User">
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

        @yield('content')

      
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
