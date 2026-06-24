<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <title>AddressBook - Ecommerce Web</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="">
    <meta property="og:type" content="">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/banner/log.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/main.css?v=3.4">

</head>

<body><style>
    /* Hero Slider Image Responsiveness */
     #footer {
     position: fixed;
     bottom: 0px;
     left: 0;
     width: 100%;
     text-align: center;
     color: black;
     font-weight: bold;
     background-color:rgb(189, 228, 205);
     padding: 10px 0;
     border-top: 1px solid #dee2e6;
     z-index: 2;
 }
    .home-slider {
        position: relative;
        overflow: hidden;
    }
    
    .single-hero-slider {
        width: 100%;
    }
    
    .single-slider-img {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 50%; /* Adjust this percentage based on your desired aspect ratio */
        overflow: hidden;
    }
    
    .single-slider-img img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    
    /* Responsive adjustments */
    @media (max-width: 1199px) {
        .single-slider-img {
            padding-bottom: 60%; /* Taller aspect ratio on smaller screens */
        }
    }
    
    @media (max-width: 991px) {
        .single-slider-img {
            padding-bottom: 70%;
        }
        
        .hero-slider-content-2 {
            padding: 20px;
        }
    }
    
    @media (max-width: 767px) {
        .single-slider-img {
            padding-bottom: 80%;
        }
        
        .slider-animated-1 {
            flex-direction: column;
        }
        
        .hero-slider-content-2 {
            text-align: center;
            padding: 15px;
        }
        
        .col-lg-7.col-md-6.col-sm-12 {
            order: -1; /* Image first on mobile */
        }
    }
    
    @media (max-width: 575px) {
        .single-slider-img {
            padding-bottom: 100%; /* Square aspect ratio on very small screens */
        }
    }
    /* Ensure content shows on all screen sizes */
@media (max-width: 768px) {
    .hero-slider-content-2 {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    .slider-animated-1 .col-lg-5 {
        order: 2; /* Content below image on mobile */
    }
    
    .slider-animated-1 .col-lg-7 {
        order: 1; /* Image above content on mobile */
    }
}
</style>
    <!-- Modal -->
   
    <!-- Quick view -->
   
                            <!-- Detail Info -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <header class="header-area header-style-1 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info">
                            <ul>
                                <li><i class="fas fa-phone-alt"></i> <a href="#">(+01) - 2345 - 6789</a></li>
                                <li><i class="fas fa-map-marker-alt"></i><a href="/contact">Our location</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4">
                        <div class="text-center">
                            <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li>Get great devices up to 50% off <a href="/shop">View details</a></li>
                                    <li>Supper Value Deals - Save more with coupons</li>
                                    <li>Trendy 25silver jewelry, save up 35% off today <a href="/productlayout2">Shop now</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4">
                        <div class="header-info header-info-right">
                           <ul>
     <li><i class="fas fa-user"></i><a href="/vendorregister">Become Vendor</a></li> 
  
    @auth
        {{-- Show logout option if user is authenticated --}}
        <li>
            <i class="fas fa-user"></i>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); this.closest('form').submit();">
                   Log Out
                </a>
            </form>
        </li>
    @else
        {{-- Show login option if user is not authenticated --}}
        <li><i class="fas fa-user"></i><a href="{{ route('login') }}">Become Member</a></li>
    @endauth
</ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                       <a href="/" style="display:inline-block;">
  <img src="assets/imgs/theme/logo.jpg" alt="logo" style=" height:75px;width:30px" >

</a>
                    </div>
                   
                        <div class="header-action-right">
                            <div class="header-action-2">
                                <div class="header-action-icon-2">
                                    <a href="/productlayout">

                                       
                                    </a>
                                </div>
                                <div class="header-action-icon-2">
                                    <a class="mini-cart-icon" href="/productlayout">

                                      
                                    </a>
                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <ul>
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="/shop"><img alt="Evara" src="assets/imgs/shop/thumbnail-3.jpg"></a>
                                                </div>
                                             
                                            </li>
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href="/shop"><img alt="Evara" src="assets/imgs/shop/thumbnail-2.jpg"></a>
                                                </div>
                                             
                                                <div class="shopping-cart-delete">
                                                    <a href="#"><i class="fas fa-cross-small"></i></a>
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="shopping-cart-footer">
                                           
                                            <div class="shopping-cart-button">
                                                <a href="/productlayout" class="outline">View cart</a>
                                                <a href="/checkout">Checkout</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <div class="logo logo-width-1 d-block d-lg-none">
<a href="/" style="display:inline-block;">
  <img src="assets/imgs/theme/logo.jpg" alt="logo" style=" height:75px;width:30px">
</a>

                    </div>
                       <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categori-button-active" href="#">
                                <span class="fas fa-list"></span> Browse Categories
                            </a>
                            <div class="categori-dropdown-wrap categori-dropdown-active-large">
                                <ul>
                                    <li class="has-children">
                                        <a href="/productlayout">Cosmetics</a>
                                        <div class="dropdown-menu">
                                            <ul class="mega-menu d-lg-flex">
                                                <li class="mega-menu-col col-lg-7">
                                                    <ul class="d-lg-flex">
                                                        <li class="mega-menu-col col-lg-6">
                                                            <ul>
                                                                <li><span class="submenu-title">Face Makeup</span></li>
                                                              
                                                             <li><a class="dropdown-item nav-link nav_item" href="/productlayout">Foundation</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Blushon</a></li>
   <li><a class="dropdown-item nav-link nav_item" href="/productlayout">Liquid Lipcolour</a></li>
      <li><a class="dropdown-item nav-link nav_item" href="/productlayout">Highlighter</a></li>
                                                                
                                                            </ul>
                                                        </li>
                                                        <li class="mega-menu-col col-lg-6">
                                                            <ul>
                                                               <li><span class="submenu-title">Eye Makeup</span></li>
                                                             <li><a class="dropdown-item nav-link nav_item" href="/productlayout">Mascara</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Eyeliner</a></li>

                                                              
                                                            
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="mega-menu-col col-lg-5">
                                                    <div class="header-banner2">
                                                        <img src="../assets/imgs/banner/g4.jpg"  style="height:200px;width:260px"   alt="menu_banner1">
                                                      
                                                    </div>
                                                   
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="has-children">
                                        <a href="/productlayout2">Jewellery</a>
                                        <div class="dropdown-menu">
                                            <ul class="mega-menu d-lg-flex">
                                                <li class="mega-menu-col col-lg-7">
                                                    <ul class="d-lg-flex">
                                                        <li class="mega-menu-col col-lg-6">
                                                            <ul>
                                                              
                                                                <li><span class="submenu-title">Neck And Ear Jewellery</span></li>
                                                                <li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Pendant</a></li>
                                                                <li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Earrings</a></li>
                                                                
                                                            </ul>
                                                        </li>
                                                        <li class="mega-menu-col col-lg-6">
                                                            <ul>  
                                                                 <li><span class="submenu-title">Hand And Finger Jewellery</span></li>
                                                                <li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Bracelet</a></li>
                                                                <li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Ring</a></li>
                                                              
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="mega-menu-col col-lg-5">
                                                    <div class="header-banner2">
                                                        <img src="../assets/imgs/banner/banner-17.webp" style="height:200px;" alt="menu_banner1">
                                                        
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>
                                   
                                                 
                                                   
                                
                                       
                                    </li>
                                </ul>
                                
                            </div>
                        </div>
                 
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul>
                                 <li>
                                        <a href="/">Home</a>
                                    </li>
                                    <li>
                                        <a href="/about">About</a>
                                    </li>
                                     
                                            
                                    <li class="position-static"><a href="/productlayout">Shop <i class="fas fa-angle-double-down"></i></a>
                                        <ul class="mega-menu">
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="/productlayout">Cosmetics</a>
                                                <ul>
                                                   <li><a class="dropdown-item nav-link nav_item" href="/productlayout">Foundation</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Blushon</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Mascara</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Eyeliner</a></li>

                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="/productlayout2">Jewellery</a>
                                                <ul>
                                                  <li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Earrings</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Pendant</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Bracelet</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Ring</a></li>

                                                </ul>
                                            </li>
                                          
                                            <li class="sub-mega-menu sub-mega-menu-width-34">
                                                <div class="menu-banner-wrap">
                                                    <a href="/productlayout"><img src="assets/imgs/banner/i3.webp" alt="Evara"></a>
                                                    <div class="menu-banner-content">
                                                        <h4>Hot deals</h4>
                                                        <h3>Don't miss<br> Trending</h3>
                                                        <div class="menu-banner-price">
                                                            <span class="new-price text-primary">Save to 50%</span>
                                                        </div>
                                                        <div class="menu-banner-btn">
                                                            <a href="/productlayout">Shop now</a>
                                                        </div>
                                                    </div>
                                                    <div class="menu-banner-discount">
                                                        <h3>
                                                            <span>35%</span> off
                                                        </h3>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                   
                                    <li><a href="#">Pages <i class="fas fa-angle-double-down"></i></a>
                                        <ul class="sub-menu">
                                            <li><a href="/about">About Us</a></li>
                                            <li><a href="/contact">Contact</a></li>
                                            <li><a href="/account">My Account</a></li>
                                            <li><a href="/userlogin">Login/Register</a></li>
                                           
                                            <li><a href="/404">404 Page</a></li>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href="/contact">Contact</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-block">
                        <p><i class="fas fa-phone-alt"></i><span>Hotline</span> 18900 807 77 </p>
                    </div>
                    <p class="mobile-promotion">Happy <span class="text-brand">Mother's Day</span>. Big Sale Up to 40%</p>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a href="/productlayout">
                                    <img alt="Evara" src="assets/imgs/theme/icons/icon-heart.svg">
                                    <span class="pro-count white">4</span>
                                </a>
                            </div>
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="/productlayout">
                                    <img alt="Evara" src="assets/imgs/theme/icons/icon-cart.svg">
                                    <span class="pro-count white">2</span>
                                </a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    <ul>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="/productlayout"><img alt="Evara" src="assets/imgs/shop/thumbnail-3.jpg"></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="/shop">Plain Striola Shirts</a></h4>
                                                <h3><span>1 × </span>Pkr800.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fas fa-cross-small"></i></a>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="/shop"><img alt="Evara" src="assets/imgs/shop/thumbnail-4.jpg"></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="/shop">Macbook Pro 2022</a></h4>
                                                <h3><span>1 × </span>Pkr3500.00</h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fas fa-cross-small"></i></a>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Total <span>Pkr383.00</span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="/productlayout">View cart</a>
                                            <a href="/checkout">Checkout</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="header-action-icon-2 d-block d-lg-none">
                                <div class="burger-icon burger-icon-white">
                                    <span class="burger-icon-top"></span>
                                    <span class="burger-icon-mid"></span>
                                    <span class="burger-icon-bottom"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="mobile-header-active mobile-header-wrapper-style">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="mobile-header-logo"  >
                   <a href="/" style="display:inline-block;">
  <img src="assets/imgs/theme/logo.jpg" alt="logo"style=" height:75px;width:30px">
</a>

                </div>
                <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                    <button class="close-style search-close">
                        <i class="icon-top"></i>
                        <i class="icon-bottom"></i>
                    </button>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="mobile-search search-style-3 mobile-header-border">
                    <form action="#">
                        <input type="text" placeholder="Search for items…">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="mobile-menu-wrap mobile-header-border">
                    <div class="main-categori-wrap mobile-header-border">
                        <a class="categori-button-active-2" href="#">
                            <span class="fas fa-list"></span> Browse Categories
                        </a>
                        <div class="categori-dropdown-wrap categori-dropdown-active-small">
                            <ul>
                                <li><a href="/productlayout">Cosmetics</a></li>
                                <li><a href="/productlayout2">Jewellry</a></li>
                                
                            </ul>
                        </div>
                    </div>
                    <!-- mobile menu start -->
                    <nav>
                        <ul class="mobile-menu">
                              <li>
                                        <a href="/">Home</a>
                                    </li>
                                    <li>
                                        <a href="/about">About</a>
                                    </li>
                           
                           <li class="position-static"><a href="/productlayout">Shop <i class="fas fa-angle-double-down"></i></a>
                                        <ul class="mega-menu">
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="/productlayout">Cosmetics</a>
                                                <ul>
                                       <li><a class="dropdown-item nav-link nav_item" href="/productlayout">Foundation</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Blushon</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Mascara</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout">Eyeliner</a></li>

                                                </ul>
                                            </li>
                                            <li class="sub-mega-menu sub-mega-menu-width-22">
                                                <a class="menu-title" href="/productlayout2">Jewellery</a>
                                                <ul>
                                                      <li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Earrings</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Pendant</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Bracelet</a></li>
<li><a class="dropdown-item nav-link nav_item" href="/productlayout2">Ring</a></li>
                                                </ul>
                                            </li>
                                          
                                            
                                   
                                    
                                  
                                   
                           
                            <li class="menu-item-has-children"><span class="menu-expand"></span><a href="#">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="/about">About Us</a></li>
                                    <li><a href="/contact">Contact</a></li>
                                    <li><a href="/account">My Account</a></li>
                                    <li><a href="/userlogin">Login/Register</a></li>
                                   
                                    <li><a href="/404">404 Page</a></li>
                                </ul>
                            </li>
      
                        </ul>
                    </nav>
                    <!-- mobile menu end -->
                </div>
                <div class="mobile-header-info-wrap mobile-header-border">
                    <div class="single-mobile-header-info mt-30">
                        <a href="/contact"> Our location </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="/userlogin">Log In / Sign Up </a>
                    </div>
                    <div class="single-mobile-header-info">
                        <a href="#">(+01) - 2345 - 6789 </a>
                    </div>
                </div>
                <div class="mobile-social-icon">
                    <h5 class="mb-15 text-grey-4">Follow Us</h5>
                    <a href="#"><img src="assets/imgs/theme/icons/icon-facebook.svg" alt=""></a>
                    <a href="#"><img src="assets/imgs/theme/icons/icon-twitter.svg" alt=""></a>
                    <a href="#"><img src="assets/imgs/theme/icons/icon-instagram.svg" alt=""></a>
                    <a href="#"><img src="assets/imgs/theme/icons/icon-pinterest.svg" alt=""></a>
                    <a href="#"><img src="assets/imgs/theme/icons/icon-youtube.svg" alt=""></a>
                </div>
            </div>
        </div>
    </div>
   <main class="main">
   <section class="home-slider position-relative pt-50">
    <div class="hero-slider-1 dot-style-1 dot-style-1-position-1">
        <!-- Slide 1 -->
        <div class="single-hero-slider single-animation-wrap">
            <div class="container">
                <div class="row align-items-center slider-animated-1">
                    <div class="col-lg-5 col-md-6 col-sm-12">
                        <div class="hero-slider-content-2">
                            <h4 class="animated">Glow Like Never Before</h4>
                            <h2 class="animated fw-900">Flawless Looks</h2>
                            <h1 class="animated fw-900 text-brand">Effortless Beauty</h1>
                            <p class="animated">Unlock your radiance with our premium makeup range</p></p>
                            <a class="animated btn btn-brush btn-brush-3" href="/productlayout">Shop Now</a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-6 col-sm-12">
                        <div class="single-slider-img single-slider-img-1">
                            <img class="img-fluid animated slider-1-1" src="assets/imgs/banner/home-hero.jpg" alt="Hero Image 1">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="single-hero-slider single-animation-wrap">
            <div class="container">
                <div class="row align-items-center slider-animated-1">
                    <div class="col-lg-5 col-md-6 col-sm-12">
                        <div class="hero-slider-content-2">
                            <h4 class="animated">Adorn Your Grace</h4>
                            <h2 class="animated fw-900">Timeless Jewelry</h2>
                            <h1 class="animated fw-900 text-7">Crafted to Shine</h1>
                            <p class="animated">Discover stunning collections — earrings, rings, necklaces & more</p>
                            <a class="animated btn btn-brush btn-brush-2" href="/productlayout2">Shop Now</a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-6 col-sm-12">
                        <div class="single-slider-img single-slider-img-1">
                            <img class="img-fluid animated slider-1-2" src="assets/imgs/banner/date.jpg" alt="Hero Image 2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
 

  
         <!-- Slide 3 -->
 <div class="single-hero-slider single-animation-wrap">
            <div class="container">
                <div class="row align-items-center slider-animated-1">
                    <div class="col-lg-5 col-md-6 col-sm-12">
                        <div class="hero-slider-content-2">
                            <h4 class="animated">Exclusive Deals</h4>
                            <h2 class="animated fw-900">Glow With Grace</h2>
                            <h1 class="animated fw-900 text-brand">Slay Everyday</h1>
                            <p class="animated">Save up to 70% off this week</p>
                            <a class="animated btn btn-brush btn-brush-3" href="/productlayout">Shop Now</a>
                        </div>
                    </div>
                  <div class="col-lg-7 col-md-6 col-sm-12">
    <div class="single-slider-img single-slider-img-1" style="width: 100%; aspect-ratio: 1 / 1; overflow: hidden;">
        <img src="assets/imgs/banner/slider5-1.png"
             alt="Hero Image 1"
             style="width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 0;">
    </div>
</div>

                </div>
            </div>
        </div>

        <!-- Slide 4 -->
        <div class="single-hero-slider single-animation-wrap">
            <div class="container">
                <div class="row align-items-center slider-animated-1">
                    <div class="col-lg-5 col-md-6 col-sm-12">
                        <div class="hero-slider-content-2">
                            <h4 class="animated">Limited Time Offer</h4>
                            <h2 class="animated fw-900">Shine Bright With</h2>
                            <h1 class="animated fw-900 text-8">Elegant Jewelry</h1>
                            <p class="animated">Up to 50% off on necklaces, rings & more</p>
                            <a class="animated btn btn-brush btn-brush-1" href="/productlayout2">Shop Now</a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-6 col-sm-12">
                        <div class="single-slider-img single-slider-img-1">
                            <img class="img-fluid animated slider-1-3" src="assets/imgs/banner/jewel.webp" alt="Hero Image 3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="slider-arrow hero-slider-1-arrow"></div>
</section>
        <br><br>
        <section class="featured section-padding position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="assets/imgs/theme/icons/feature-1.png" alt="">
                            <h4 class="bg-1">Free Shipping</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="assets/imgs/theme/icons/feature-2.png" alt="">
                            <h4 class="bg-3">Online Order</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="assets/imgs/theme/icons/feature-3.png" alt="">
                            <h4 class="bg-2">Save Money</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="assets/imgs/theme/icons/feature-4.png" alt="">
                            <h4 class="bg-4">Promotions</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="assets/imgs/theme/icons/feature-5.png" alt="">
                            <h4 class="bg-5">Happy Sell</h4>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                        <div class="banner-features wow fadeIn animated hover-up">
                            <img src="assets/imgs/theme/icons/feature-6.png" alt="">
                            <h4 class="bg-6">24/7 Support</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="product-tabs section-padding position-relative wow fadeIn animated">
            <div class="bg-square"></div>
            <div class="container">
                <div class="tab-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one" aria-selected="true">Featured</button>
                        </li>
                      
                    </ul>
                    <a href="/productlayout2" class="view-more d-none d-md-flex">View More<i class="fas fa-angle-double-right"></i></a>
                </div>
                <!--End nav-tabs-->
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/banner/silver-ring.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/sil-ring.webp" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Hot</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap" data-id="product-25">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Silver Ring</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>90%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr338.85 </span>
                                            <span class="old-price">Pkr445.8</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6"  data-id="product-22">
                                <div class="product-cart-wrap mb-30">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/banner/bracelet.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/bracelet.webp" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="new">New</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Crystal Blue Bracelet</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>50%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr338.85 </span>
                                            <span class="old-price">Pkr445.8</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30" data-id="product-30">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/banner/silver-pendant.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/silver-earrings.webp" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="best">Best Sell</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Silver Pendant and Earrings</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>95%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr840 </span>
                                            <span class="old-price">Pkr445</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="cart"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30" data-id="product-24">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/banner/product.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/product38.webp" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="sale">Sale</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Rose Gold Ring</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                banner/bracelet.webp</span>
                                            <span class="old-price">Pkr535</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-xs-30" data-id="product-41">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/shop/images.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/images.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">-30%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Gold Bracelet</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr270 </span>
                                            <span class="old-price">Pkr450</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-xs-30" data-id="product-28">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/banner/blue-earrings-4.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/blue-earrings.webp" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">-22%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Blue Earrings</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr240 </span>
                                            <span class="old-price">Pkr245</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-xs-30" data-id="product-27">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/banner/gold-vermeil-hoops.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/gold-vermeil-hoops-.webp" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="new">New</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Gold Vermeil Hoops</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>98%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr275 </span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap" data-id="product-32">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout2">
                                                <a href="/productlayout2">
                                                <img class="default-img" src="assets/imgs/shop/oasis-necklace.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/oasis-necklace.jpg" alt="">
                                            </a>
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout2">Jewellery</a>
                                        </div>
                                        <h2><a href="/productlayout2">Oasis Necklace</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr230 </span>
                                            <span class="old-price">Pkr420</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab one (Featured)-->
                   
                </div>
                <!--End tab-content-->
            </div>
        </section>
        <section class="banner-2 section-padding pb-0">
            <div class="container">
                <div class="banner-img banner-big wow fadeIn animated f-none">
                    <img src="assets/imgs/banner/slide-1.jpg" alt="">
                   
                </div>
            </div>
        </section>
        <section class="popular-categories section-padding mt-15 mb-25">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>Popular</span> Categories</h3>
                <div class="carausel-6-columns-cover position-relative">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-arrows"></div>
                    <div class="carausel-6-columns" id="carausel-6-columns">
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout"><img src="assets/imgs/banner/blush.jpg" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout">Blushon</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout"> <img src="assets/imgs/banner/mas.jpg" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout">Mascara</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout2"><img src="assets/imgs/banner/s2.webp" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout2">Earring</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout2"><img src="assets/imgs/shop/brac.jpeg" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout2">Bracelet</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                 
                                <a href="/productlayout"><img src="assets/imgs/shop/r2.jpg" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout">Eyeliner</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout"><img src="assets/imgs/banner/fou.jpg" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout">Foundation</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout2"><img src="assets/imgs/banner/product.webp" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout2">Ring</a></h5>
                        </div>
                        <div class="card-1">
                            <figure class=" img-hover-scale overflow-hidden">
                                <a href="/productlayout2"><img src="assets/imgs/banner/silver-pendant.webp" alt=""></a>
                            </figure>
                            <h5><a href="/productlayout2">Pendant</a></h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="banners mb-15">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="assets/imgs/banner/1.jpg" alt="">
                          
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="banner-img wow fadeIn animated">
                            <img src="assets/imgs/banner/2.jpg" alt="">
                            
                        </div>
                    </div>
                    <div class="col-lg-4 d-md-none d-lg-flex">
                        <div class="banner-img wow fadeIn animated  mb-sm-0">
                            <img src="assets/imgs/banner/3.jpg" alt="">
                           
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="product-tabs section-padding position-relative wow fadeIn animated">
            <div class="bg-square"></div>
            <div class="container">
                <div class="tab-header">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one" aria-selected="true">Featured</button>
                        </li>
                      
                    </ul>
                    <a href="/productlayout" class="view-more d-none d-md-flex">View More<i class="fas fa-angle-double-right"></i></a>
                </div>
                <!--End nav-tabs-->
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                        <div class="row product-grid-4">
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30"data-id="product-11">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                                <img class="default-img" src="assets/imgs/banner/liner.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/liner1.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Hot</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">EyeLiner</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>90%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr238 </span>
                                            <span class="old-price">Pkr245</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30" data-id="product-4">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                                <img class="default-img" src="assets/imgs/banner/fou.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/fou.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="new">New</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Liquid Foundation</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>50%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr2385 </span>
                                            <span class="old-price">Pkr2558</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30" data-id="product-12">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                                  <img class="default-img" src="assets/imgs/banner/blush.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/blush.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="best">Best Sell</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Blushon</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>95%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr2300 </span>
                                            <span class="old-price">Pkr2450</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="cart"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30" data-id="product-7">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
  <img class="default-img" src="assets/imgs/shop/ma1.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/ma1.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="sale">Sale</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Double Shade Blushon</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                banner/bracelet.webp</span>
                                            <span class="old-price">Pkr535</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-xs-30" data-id="product-7">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                                <img class="default-img" src="assets/imgs/banner/mas.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/mas1.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">-30%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Mascara</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr3700 </span>
                                            <span class="old-price">Pkr4500</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-xs-30" data-id="product-10">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                                  <img class="default-img" src="assets/imgs/shop/b2.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/b2.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">-22%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Liquid Lipstick</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr1400 </span>
                                            <span class="old-price">Pkr2450</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-xs-30"data-id="product-2">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                               <img class="default-img" src="assets/imgs/shop/r2.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/r2.jpg" alt="">
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="new">New</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Contour Pallette</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>98%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr1275.85 </span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap" data-id="product-3">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="/productlayout">
                                                <a href="/productlayout">
                                                 <img class="default-img" src="assets/imgs/shop/f1.jpg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/f1.jpg" alt="">
                                            </a>
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fas fa-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="/productlayout">Cosmetics</a>
                                        </div>
                                        <h2><a href="/productlayout">Gold Highlighter</a></h2>
                                        <div class="rating-result" title="90%">
                                            <span>
                                                <span>70%</span>
                                            </span>
                                        </div>
                                        <div class="product-price">
                                            <span>Pkr2300 </span>
                                            <span class="old-price">Pkr4200</span>
                                        </div>
                                        <div class="product-action-1 show">
                                            <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End product-grid-4-->
                    </div>
                    <!--En tab one (Featured)-->
                  
              
        </section>
      
                        
      <section class="deals section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 deal-co">
                <div class="deal wow fadeIn animated mb-md-4 mb-sm-4 mb-lg-0" style="background-image: url('assets/imgs/banner/banner-20.webp');">
                    <div class="deal-top">
                        <h2 class="text-brand">Beauty Deal of the Day</h2>
                        <h5>Limited stock available!</h5>
                    </div>
                    <div class="deal-content">
                        <h6 class="product-title"><a href="/productlayout">Luxury Skincare Set – Hydrate & Glow</a></h6>
                        <div class="product-price"><span class="new-price">Pkr59.00</span><span class="old-price">Pkr79.99</span></div>
                    </div>
                    <div class="deal-bottom">
                        <p>Hurry Up! Offer Ends In:</p>
                        <div class="deals-countdown" data-countdown="2025/07/01 00:00:00"></div>
                        <a href="/productlayout" class="btn hover-up">Shop Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 deal-co">
                <div class="deal wow fadeIn animated" style="background-image: url('assets/imgs/banner/i2.webp');">
                    <div class="deal-top">
                        <h2 class="text-brand">Makeup Deal</h2>
                        <h5>Glow up your routine</h5>
                    </div>
                    <div class="deal-content">
                        <h6 class="product-title"><a href="/productlayout">Essential Makeup Kit – All-in-One Beauty Set</a></h6>
                        <div class="product-price"><span class="new-price">Pkr49.00</span><span class="old-price">Pkr65.00</span></div>
                    </div>
                    <div class="deal-bottom">
                        <p>Hurry Up! Offer Ends In:</p>
                        <div class="deals-countdown" data-countdown="2025/07/15 00:00:00"></div>
                        <a href="/productlayout" class="btn hover-up">Shop Now <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        <section class="section-padding">
            <div class="container">
                <h3 class="section-title mb-20 wow fadeIn animated"><span>Featured</span> Brands</h3>
                <div class="carausel-6-columns-cover position-relative wow fadeIn animated">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-3-arrows"></div>
                    <div class="carausel-6-columns text-center" id="carausel-6-columns-3">
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-1.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-2.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-3.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-4.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-5.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-6.png" alt="">
                        </div>
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="assets/imgs/banner/brand-3.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="bg-grey-9 section-padding">
            <div class="container pt-25 pb-25">
                <div class="heading-tab d-flex">
                    <div class="heading-tab-left wow fadeIn animated">
                        <h3 class="section-title mb-20"><span>Monthly</span> Best Sell</h3>
                    </div>
                   
                </div>
                <div class="row">
                    <div class="col-lg-3 d-none d-lg-flex">
                        <div class="banner-img style-2 wow fadeIn animated">
                            <img src="assets/imgs/banner/jewelry.png" alt="">
                            
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-12">
                        <div class="tab-content wow fadeIn animated" id="myTabContent-1">
                            <div class="tab-pane fade show active" id="tab-one-1" role="tabpanel" aria-labelledby="tab-one-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout2">
                                                       <img class="default-img" src="assets/imgs/banner/bracelet.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/brac.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">Hot</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/productlayout2">Nulla</a>
                                                </div>
                                                <h2><a href="/productlayout2">Maecenas eget</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout2">
                                                      <img class="default-img" src="assets/imgs/shop/brac.jpeg" alt="">
                                                <img class="hover-img" src="assets/imgs/shop/brac.jpeg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="new">New</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/productlayout2">Duis </a>
                                                </div>
                                                <h2><a href="/productlayout2">Luctus suscipit</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr138.85 </span>
                                                    <span class="old-price">Pkr145.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout2">
                                                       <img class="default-img" src="assets/imgs/banner/silver-pendant.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/silver-earrings.webp" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="best">Best Sell</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/productlayout2">Fusce </a>
                                                </div>
                                                <h2><a href="/productlayout2">Aliquam ac</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr152.85 </span>
                                                    <span class="old-price">Pkr156.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout2">
                                                       <img class="default-img" src="assets/imgs/banner/silver-ring.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/sil-ring.webp" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">-12%</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/productlayout2">Nunc </a>
                                                </div>
                                                <h2><a href="/productlayout2">Fusce et ligula</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout2">
                                                       <img class="default-img" src="assets/imgs/banner/product.webp" alt="">
                                                <img class="hover-img" src="assets/imgs/banner/product38.webp" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="sale">Sale</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/productlayout2">Aliquam</a>
                                                </div>
                                                <h2><a href="/productlayout2">Morbi lacinia</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--End tab-pane-->
                            <div class="tab-pane fade" id="tab-two-1" role="tabpanel" aria-labelledby="tab-two-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-2-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns-2">
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout">
                                                        <img class="default-img" src="assets/imgs/shop/product-6-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-6-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">Hot</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Cotton Leaf Printed 2</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout">
                                                        <img class="default-img" src="assets/imgs/shop/product-7-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-7-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="new">New</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Smart Speaker</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr138.85 </span>
                                                    <span class="old-price">Pkr145.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/productlayout">
                                                        <img class="default-img" src="assets/imgs/shop/product-5-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-5-1.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="best">Best Sell</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Hugy Speaker</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr152.85 </span>
                                                    <span class="old-price">Pkr156.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-10-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-10-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">-12%</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Smart Speaker</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-12-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-12-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="sale">Sale</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Cotton Leaf Printed</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tab-three-1" role="tabpanel" aria-labelledby="tab-three-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-3-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns-3">
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-8-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-8-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">Hot</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Cotton Leaf Printed</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-13-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-13-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="new">New</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Smart Speaker</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr138.85 </span>
                                                    <span class="old-price">Pkr145.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-14-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-14-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="best">Best Sell</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Hugy Speaker</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr152.85 </span>
                                                    <span class="old-price">Pkr156.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-15-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-15-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">-12%</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Smart Speaker</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-cart-wrap">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="/shop">
                                                        <img class="default-img" src="assets/imgs/shop/product-11-1.jpg" alt="">
                                                        <img class="hover-img" src="assets/imgs/shop/product-11-2.jpg" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal">
<i class="fas fa-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-heart"></i></a>
                                                    <a aria-label="Add To Cart" class="action-btn small hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="sale">Sale</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <div class="product-category">
                                                    <a href="/shop">Watch</a>
                                                </div>
                                                <h2><a href="/shop">Cotton Leaf Printed</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>70%</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>Pkr238.85 </span>
                                                    <span class="old-price">Pkr245.8</span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" class="action-btn hover-up" href="/productlayout"><i class="fas fa-shopping-cart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End tab-content-->
                    </div>
                    <!--End Col-lg-9-->
                </div>
            </div>
        </section>
       
                                  
                                      
                              
                                      
                   
                  
                       
     
        <section class="mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="banner-bg wow fadeIn animated" style="background-image: url('assets/imgs/banner/banner-8.jpg')">
                            <div class="banner-content">
                                <h5 class="text-grey-4 mb-15">Shop Today’s Deals</h5>
                                <h2 class="fw-600">Grab <span class="text-brand">Your Favourites</span>. Big Sale Up to 40%</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="mb-45">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-sm-5 mb-md-0">
                        <div class="banner-img wow fadeIn animated mb-md-4 mb-lg-0">
                            <img src="assets/imgs/banner/add-banner-4.jpg" alt="">
                            <div class="banner-text">
                                <span class="text-brand"  style="font-weight: bold;">Always Make Room </span>
                                <h4>For A Little <br>Beauty In Your Life</h4>
                                <a href="/shop" style="font-weight: bold;">Shop Now <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-sm-5 mb-md-0">
                        <h4 class="section-title style-1 mb-30 wow fadeIn animated">Deals & Outlet</h4>
                        <div class="product-list-small wow fadeIn animated">
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout2"><img src="assets/imgs/banner/s1.webp" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout2">Blue Ring</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238.85 </span>
                                        <span class="old-price">Pkr245.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout2"><img src="assets/imgs/banner/s2.webp" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout2">Butterfly Earring</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238.85 </span>
                                        <span class="old-price">Pkr245.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout2"><img src="assets/imgs/banner/s3.webp" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout2">Blue Earring</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238.85 </span>
                                        <span class="old-price">Pkr245.8</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-sm-5 mb-md-0">
                        <h4 class="section-title style-1 mb-30 wow fadeIn animated">Top Selling</h4>
                        <div class="product-list-small wow fadeIn animated">
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout"><img src="assets/imgs/banner/lip.png" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout">Liquid Lipstick</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr1400 </span>
                                        <span class="old-price">Pkr2458</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout"><img src="assets/imgs/banner/liner.jpg" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout">Eyeliner</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238 </span>
                                        <span class="old-price">Pkr245</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout"><img src="assets/imgs/banner/blush.jpg" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout">Blushon</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr2300 </span>
                                        <span class="old-price">Pkr2450</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title style-1 mb-30 wow fadeIn animated">Hot Releases</h4>
                        <div class="product-list-small wow fadeIn animated">
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout2"><img src="assets/imgs/banner/product.webp" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout2">Rose Gold Ring</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238.85 </span>
                                        <span class="old-price">Pkr245.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout2"><img src="assets/imgs/banner/silver-pendant.webp" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout2">Silver Pendant</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238.85 </span>
                                        <span class="old-price">Pkr245.8</span>
                                    </div>
                                </div>
                            </article>
                            <article class="row align-items-center">
                                <figure class="col-md-4 mb-0">
                                    <a href="/productlayout2"><img src="assets/imgs/banner/oasis-necklace.jpg" alt=""></a>
                                </figure>
                                <div class="col-md-8 mb-0">
                                    <h4 class="title-small">
                                        <a href="/productlayout2">Oasis Necklace</a>
                                    </h4>
                                    <div class="product-price">
                                        <span>Pkr238.85 </span>
                                        <span class="old-price">Pkr245.8</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
   <footer class="main">
        <section class="newsletter p-30 text-white wow fadeIn animated">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-md-3 mb-lg-0">
                        <div class="row align-items-center">
                            <div class="col flex-horizontal-center">
                                <img class="icon-email" src="../assets/imgs/theme/icons/icon-email.svg" alt="">
                                <h4 class="font-size-20 mb-0 ml-3">Sign up to Newsletter</h4>
                            </div>
                            <div class="col my-4 my-md-0 des">
                                <h5 class="font-size-15 ml-4 mb-0">...and receive <strong>Pkr25 coupon for first shopping.</strong></h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <!-- Subscribe Form -->
                        <form class="form-subcriber d-flex wow fadeIn animated">
                            <input type="email" class="form-control bg-white font-small" placeholder="Enter your email">
                            <button class="btn bg-dark text-white" type="submit">Subscribe</button>
                        </form>
                        <!-- End Subscribe Form -->
                    </div>
                </div>
            </div>
        </section>
        <section class="section-padding footer-mid">
            <div class="container pt-15 pb-20">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="widget-about font-md mb-md-5 mb-lg-0">
                            <div class="logo logo-width-1 wow fadeIn animated">
                               <a href="/" style="display:inline-block;">
  <img src="assets/imgs/theme/logo.jpg" alt="logo" style=" height:75px;width:30px" >
</a>

                            </div>
                            <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">Contact</h5>
                            <p class="wow fadeIn animated">
                                <strong>Address: </strong>Dolmen Mall ,Tariq Road,Karachi
                            </p>
                            <p class="wow fadeIn animated">
                                <strong>Phone: </strong> (123) 456-7890

                            </p>
                            <p class="wow fadeIn animated">
                                <strong>Hours: </strong>10:00 - 8:00, Mon - Sat
                            </p>
                            <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                           <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
    <a href="https://www.facebook.com/login" target="_blank" rel="noopener">
        <img src="../assets/imgs/theme/icons/icon-facebook.svg" alt="Facebook Login">
    </a>
    <a href="https://twitter.com/login" target="_blank" rel="noopener">
        <img src="../assets/imgs/theme/icons/icon-twitter.svg" alt="Twitter Login">
    </a>
    <a href="https://www.instagram.com/accounts/login/" target="_blank" rel="noopener">
        <img src="../assets/imgs/theme/icons/icon-instagram.svg" alt="Instagram Login">
    </a>
    <a href="https://www.pinterest.com/login/" target="_blank" rel="noopener">
        <img src="../assets/imgs/theme/icons/icon-pinterest.svg" alt="Pinterest Login">
    </a>
    <a href="https://accounts.google.com/ServiceLogin?service=youtube" target="_blank" rel="noopener">
        <img src="../assets/imgs/theme/icons/icon-youtube.svg" alt="YouTube Login">
    </a>
</div>

                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3">
                        <h5 class="widget-title wow fadeIn animated">Quick Links</h5>
                        <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0">
                             <li><a href="/">Home</a></li>
                            <li><a href="/about">About</a></li>
                           <li><a href="/productlayout">Shop Cosmetics</a></li>
                           <li><a href="/productlayout2">Shop Jewellery</a></li>
                            <li><a href="/contact">Contact Us</a></li>
                         
                        </ul>
                    </div>
                    <div class="col-lg-2  col-md-3">
                        <h5 class="widget-title wow fadeIn animated">My Account</h5>
                        <ul class="footer-list wow fadeIn animated">
                            <li><a href="/userlogin">Sign In</a></li>
                            <li><a href="/cart">Cart</a></li>
                            <li><a href="/wishlist">My Wishlist</a></li>
                          
                           
                            <li><a href="/checkout">Order</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <h5 class="widget-title wow fadeIn animated">Install App</h5>
                        <div class="row">
                            <div class="col-md-8 col-lg-12">
                                <p class="wow fadeIn animated">From App Store or Google Play</p>
                                <div class="download-app wow fadeIn animated">
                                    <a href="#" class="hover-up mb-sm-4 mb-lg-0"><img class="active" src="../assets/imgs/theme/app-store.jpg" alt=""></a>
                                    <a href="#" class="hover-up"><img src="../assets/imgs/theme/google-play.jpg" alt=""></a>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-12 mt-md-3 mt-lg-0">
                                <p class="mb-20 wow fadeIn animated">Secured Payment Gateways</p>
                                <img class="wow fadeIn animated" src="../assets/imgs/theme/payment-method.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container pb-20 wow fadeIn animated">
            <div class="row">
                <div class="col-12 mb-20">
                    <div class="footer-bottom"></div>
                </div>
                <div class="col-lg-6">
                    <p class="float-md-left font-sm text-muted mb-0">&copy; 2025, <strong class="text-brand">AddressBook</strong> - Ecommerce Website </p>
                </div>
                <div class="col-lg-6">
                    <p class="text-lg-end text-start font-sm text-muted mb-0">
                        Designed by <a href="#" target="_blank">Atthemes.com</a>. All rights reserved
                    </p>
                </div>
            </div>
        </div>
          <!-- Ticker Starts -->
  <div id="footer"></div>
  <!-- Ticker Ends -->
    </footer>
    <!-- Preloader Start -->
   
    <!-- Vendor JS-->
    <script src="assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
    <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="assets/js/plugins/slick.js"></script>
    <script src="assets/js/plugins/jquery.syotimer.min.js"></script>
    <script src="assets/js/plugins/wow.js"></script>
    <script src="assets/js/plugins/jquery-ui.js"></script>
    <script src="assets/js/plugins/perfect-scrollbar.js"></script>
    <script src="assets/js/plugins/magnific-popup.js"></script>
    <script src="assets/js/plugins/select2.min.js"></script>
    <script src="assets/js/plugins/waypoints.js"></script>
    <script src="assets/js/plugins/counterup.js"></script>
    <script src="assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="assets/js/plugins/images-loaded.js"></script>
    <script src="assets/js/plugins/isotope.js"></script>
    <script src="assets/js/plugins/scrollup.js"></script>
    <script src="assets/js/plugins/jquery.vticker-min.js"></script>
    <script src="assets/js/plugins/jquery.theia.sticky.js"></script>
    <script src="assets/js/plugins/jquery.elevatezoom.js"></script>
    <!-- Template  JS -->
    <script src="./assets/js/main.js?v=3.4"></script>
    <script src="./assets/js/shop.js?v=3.4"></script>


    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"949743bf0f2d8e3a","version":"2025.5.0","r":1,"token":"3aa9a3481f734e94bceb8bb1bd648ba1","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}}}'
        crossorigin="anonymous"></script>
         <!-- Geo Location Starts -->

  <script>
    $(document).ready(function () {
      function updateDateTimeAndLocation() {
        const date = new Date();
        const dateString = date.toLocaleDateString(); // Get the date in MM/DD/YYYY format
        const timeString = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' }); // Get time in HH:MM:SS format
        const dayString = date.toLocaleDateString('en-US', { weekday: 'long' }); // Get the day of the week

        getLocationAndUpdateFooter(dayString, dateString, timeString);
      }

      function getLocationAndUpdateFooter(dayString, dateString, timeString) {
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(
            function (position) {
              const latitude = position.coords.latitude;
              const longitude = position.coords.longitude;

              getCityAndCountry(latitude, longitude, function (cityName, countryCode) {
                getFullCountryName(countryCode, function (countryName) {
                  $('#footer').text(`${dayString}, ${dateString} ${timeString}, ${cityName}, ${countryName}`);
                });
              });
            },
            function (error) {
              console.error('Geolocation error:', error.message);
              $('#footer').text(`${dayString}, ${dateString} ${timeString} - Location access denied`);
            }
          );
        } else {
          console.error('Geolocation not supported by this browser.');
          $('#footer').text(`${dayString}, ${dateString} ${timeString} - Geolocation not supported`);
        }
      }

      function getCityAndCountry(latitude, longitude, callback) {
        const apiKey = '2ac73c9436104aef95b307fc30de7bdc'; // Replace with your OpenWeatherMap API key
        const url = `https://api.openweathermap.org/data/2.5/weather?lat=${latitude}&lon=${longitude}&appid=${apiKey}`;

        $.get(url, function (data) {
          console.log('OpenWeatherMap API response:', data);
          if (data && data.name && data.sys && data.sys.country) {
            callback(data.name, data.sys.country); // City name and country code
          } else {
            callback('City not found', 'Country not found');
          }
        }).fail(function () {
          console.error('Failed to fetch data from OpenWeatherMap API.');
          callback('API error', 'API error');
        });
      }

      function getFullCountryName(countryCode, callback) {
        const url = `https://restcountries.com/v3.1/alpha/${countryCode}`;
        $.get(url, function (data) {
          console.log('REST Countries API response:', data);
          if (data && data[0] && data[0].name && data[0].name.common) {
            callback(data[0].name.common); // Full country name
          } else {
            callback('Country not found');
          }
        }).fail(function () {
          console.error('Failed to fetch data from REST Countries API.');
          callback('API error');
        });
      }
      updateDateTimeAndLocation();
      setInterval(updateDateTimeAndLocation, 1000);
    });
  </script>
  <!-- Geo Location Ends -->
   


  <script>
    "use strict";

    !function () {
      var t = window.driftt = window.drift = window.driftt || [];
      if (!t.init) {
        if (t.invoked) return void (window.console && console.error && console.error("Drift snippet included twice."));
        t.invoked = !0, t.methods = ["identify", "config", "track", "reset", "debug", "show", "ping", "page", "hide", "off", "on"],
          t.factory = function (e) {
            return function () {
              var n = Array.prototype.slice.call(arguments);
              return n.unshift(e), t.push(n), t;
            };
          }, t.methods.forEach(function (e) {
            t[e] = t.factory(e);
          }), t.load = function (t) {
            var e = 3e5, n = Math.ceil(new Date() / e) * e, o = document.createElement("script");
            o.type = "text/javascript", o.async = !0, o.crossorigin = "anonymous", o.src = "https://js.driftt.com/include/" + n + "/" + t + ".js";
            var i = document.getElementsByTagName("script")[0];
            i.parentNode.insertBefore(o, i);
          };
      }
    }();
    drift.SNIPPET_VERSION = '0.3.1';
    drift.load('v4cv7fuemk4g');
  </script> 
  <!-- End of Async Drift Code -->

  <!-- Whatsapp Icon  -->
 <script src="https://static.elfsight.com/platform/platform.js" async></script>
<div class="elfsight-app-fc17b573-9376-489c-b5f9-0fa5ddb531b5" data-elfsight-app-lazy></div>

</body>
</html>