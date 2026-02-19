@extends('website.layout.headerFooter')
@section('content')
<!-- Main Banner -->
    <section class="main-banner" id="main-banner" style="background-image: url(./assets/images/pro-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="banner-content text-center">
                        <h1 class="h1-title wow zoomIn" data-wow-duration="800ms ">
                            <span class="text-wrapper">
						    <span class="letters">Products</span>
                            </span>
                        </h1>
       
                    </div>
                </div>
            </div>
        </div>
    </section>
   <!-- Price  -->
    <section class="price" id="price">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="price-frame wow fadeInLeftBig">
                        <div class="price-img" style="background-image: url(./assets/images/element5-digital-ooPx1bxmTc4-unsplash.jpg);">

                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="title">
                        <h2 class="h2-title wow fadeInRightBig" data-wow-duration="800ms">Prices</h2>
                        <h3 class="h3-title">Haircut Prices</h3>
                    </div>
                  <div class="for-desk">
    <div class="row">
        @foreach($products->take(4) as $index => $product)
            <div class="col-lg-6">
                <div class="price-box wow zoomIn" data-wow-duration="{{ 500 + ($index * 300) }}ms">
                    <img src="{{ asset($product->proimg) }}" style="width:100% !important;height:500px !important;object-fit:cover" alt="{{ $product->proname }}">
                    <h3 style="font-size:large !important">{{ $product->proname }}</h3>
                    <div class="hover">
                        <a href="javascript:void(0)" class="price-tag">{{ $product->proprice }} PKR</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

                    <div class="for-mobile">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="price-box wow fadeInLeftBig">
                                    <img src="./assets/images/icons/hair-cut&blow-dry.png" alt="Hair Cut">
                                    <h3>Hair Cut With Blow Dry</h3>
                                    <div class="hover">
                                        <a href="javascript:void(0)" class="price-tag">$18.9</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row mt-3">
        @foreach($products->skip(6) as $index => $product)
            <div class="col-lg-4">
                <div class="price-box wow zoomIn" data-wow-duration="{{ 500 + ($index * 300) }}ms">
                    <img src="{{ asset($product->proimg) }}" style="width:100% !important;height:500px !important;object-fit:cover" alt="{{ $product->proname }}">
                    <h3 style="font-size:large !important">{{ $product->proname }}</h3>
                    <div class="hover">
                        <a href="javascript:void(0)" class="price-tag">{{ $product->proprice }} PKR</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</div>
    </section>
    <!-- End Price -->
    <!-- Testimonials -->
    <section class="testimonials" id="testimonials">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="title">
                        <h2 class="h2-title wow zoomIn" data-wow-duration="800ms">They said</h2>
                        <h3 class="h3-title">testimonials</h3>
                    </div>
                </div>
            </div>
            <div class="testimonial-section wow slideInRight" data-wow-duration="800ms" style="visibility: visible; animation-duration: 800ms; animation-name: slideInRight;">

                <div class="row">

                    <div class="col-lg-6">

                        <div class="testimonials-box">

                            <div class="testimonials-before"></div>


                            <div class="overflow-text">

                                <p>The products are truly outstanding! From packaging to quality, everything feels 
                                    luxurious and long-lasting. I finally found a brand I can trust.From flawless makeup to stunning jewellery, everything exceeded my expectations. Their attention to detail and sense of style made me feel like I was ready for the red carpet! </p>

                            </div>
                            <h3>- Sara Khan</h3>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="testimonials-box">

                            <div class="testimonials-before"></div>
                            <div class="overflow-text">

                                <p>“Ordering was super easy and my parcel arrived right on time. The support team 
                                    was so helpful and made sure I had a smooth experience.The jewellery pieces are pure perfection — classy, detailed, and full of sparkle. Each design feels unique and adds an effortless touch of grace to any outfit I wear </p>

                            </div>
                            <h3>- Hafsa Khan</h3>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>
    <!-- End Testimonials -->

@endsection