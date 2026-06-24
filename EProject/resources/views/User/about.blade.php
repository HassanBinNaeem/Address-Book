@extends('User.layout')
@section('content')
<main class="main single-page">
    <div class="page-header breadcrumb-wrap bg-light py-3">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ url('/') }}" rel="nofollow">Home</a>
                
             
               
                <span class="text-brand">About</span>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="section-padding">
        <div class="container pt-25">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start mb-lg-0 mb-4">
                    <h6 class="mt-0 mb-2 text-uppercase font-sm text-brand">Elegance Redefined</h6>
                    <h1 class="font-heading display-5 fw-bold mb-3">Luxury Cosmetics & Handcrafted Jewelry</h1>
                    <p class="mb-3 fs-6 text-muted">Indulge in our hand-picked selection of luxury cosmetics and artisan-crafted jewelry, curated to bring out your natural beauty and unique style.</p>
                    <p class="mb-4 fs-6 text-muted">Explore collections designed to inspire confidence and sparkle — inside and out.</p>
                    <a href="{{ url('/productlayout2') }}" class="btn btn-brand btn-shadow-brand px-4 py-2">Shop Now</a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('assets/imgs/banner/about.png') }}" alt="Cosmetics and Jewelry" class="img-fluid rounded shadow-sm">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="pt-50 pb-50 bg-brand-muted">
        <div class="container">
            <div class="row mb-50 text-center">
                <div class="col-lg-12">
                    <h6 class="text-brand font-sm mb-2">Our Collections</h6>
                    <h2 class="text-grey-1 fw-bold">Shop by Category</h2>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('assets/imgs/banner/abou2.png') }}" class="img-fluid border-radius-10 mb-3 shadow-sm" alt="Skincare">
                    <h4 class="mb-2">Makeup Essentials</h4>
                    <p class="text-grey-3">Premium pigments and long-lasting wear for radiant skin.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('assets/imgs/banner/jwe.png') }}" class="img-fluid border-radius-10 mb-3 shadow-sm" alt="Jewelry">
                    <h4 class="mb-2">Classic Jewellery</h4>
                    <p class="text-grey-3">Delicately crafted with love — perfect for every occasion.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('assets/imgs/banner/about2.png') }}" class="img-fluid border-radius-10 mb-3 shadow-sm" alt="Makeup">
                    <h4 class="mb-2">Makeup Essentials</h4>
                    <p class="text-grey-3">Premium pigments and long-lasting wear — beauty that stays with you.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <!-- <section class="section-padding">
        <div class="container pt-25">
            <div class="row text-center mb-50">
                <div class="col-lg-12">
                    <h6 class="text-brand font-sm">Why Choose Us</h6>
                    <h2 class="text-grey-1 fw-bold">Craftsmanship Meets Care</h2>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <img src="{{ asset('assets/imgs/theme/icons/icon-quality.svg') }}" class="mb-20" alt="Premium Quality">
                    <h5 class="fw-semibold">Premium Quality</h5>
                    <p class="text-grey-3">Every product is tested, refined, and loved by experts.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <img src="{{ asset('assets/imgs/theme/icons/icon-organic.svg') }}" class="mb-20" alt="Organic">
                    <h5 class="fw-semibold">100% Organic</h5>
                    <p class="text-grey-3">Cruelty-free, paraben-free, eco-friendly packaging.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <img src="{{ asset('assets/imgs/theme/icons/icon-shipping.svg') }}" class="mb-20" alt="Shipping">
                    <h5 class="fw-semibold">Free Shipping</h5>
                    <p class="text-grey-3">On all orders above PKR 2000 across Pakistan.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <img src="{{ asset('assets/imgs/theme/icons/icon-support.svg') }}" class="mb-20" alt="Support">
                    <h5 class="fw-semibold">Dedicated Support</h5>
                    <p class="text-grey-3">Need help? Our team is just a message away.</p>
                </div>
            </div>
        </div> -->
    </section>

    <!-- Brands -->
    <section class="pt-50 pb-50 section-border">
        <div class="container">
            <div class="text-center mb-50">
                <h3 class="section-title mb-15 wow fadeIn animated"><span>Our Trusted</span> Brands</h3>
                <p class="text-grey-3">We proudly collaborate with top global and local beauty artisans.</p>
            </div>
            <div class="carausel-6-columns-cover position-relative wow fadeIn animated">
                <div class="carausel-6-columns text-center" id="carausel-6-columns-3">
                    @for($i = 1; $i <= 6; $i++)
                        <div class="brand-logo">
                            <img class="img-grey-hover" src="{{ asset("assets/imgs/banner/brand-$i.png") }}" alt="Brand {{ $i }}">
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
