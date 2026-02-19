@extends('website.layout.headerFooter')
@section('content')
<!-- Main Banner -->
    <section class="main-banner" id="main-banner" style="background-image: url(./assets/images/about-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="banner-content text-center">
                        <h1 class="h1-title wow zoomIn" data-wow-duration="800ms ">
                            <span class="text-wrapper">
						    <span class="letters">About</span>
                            </span>
                        </h1>
       
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section class="about-us" id="about-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="about-content wow fadeInLeftBig">
                        <h2 class="h2-title" data-wow-duration="1000ms">about us</h2>
                        <h3 class="h3-title">Our Story of Elegance</h3>
                        <div class="overflow-text">
                            <p>   Our journey is inspired by the art of self-expression, offering you products that not only 
        enhance your look but also celebrate your individuality. Discover a collection where beauty 
        meets brilliance.From timeless jewellery to premium cosmetics, we have been crafting beauty and elegance that 
        enhances your personality.<br><br> Each piece is designed with passion and detail, bringing luxury
        closer to you.Handcrafted designs with timeless elegance that make every moment shine brighter.Luxury beauty products crafted to enhance your natural glow and confidence.
    Unique seasonal collections offering the latest trends in beauty and jewellery.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="about-frame wow fadeInRightBig">
                        <div class="about-image" style="background-image: url(./assets/images/hero-slider-1.jpg);">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About Us -->

@endsection