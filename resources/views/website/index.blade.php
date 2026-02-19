@extends('website.layout.headerFooter')
@section('content')
<!-- Main Banner -->
    <section class="main-banner" id="main-banner" style="background-image: url(./assets/images/pic-2.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="banner-content text-center">
                        <h1 class="h1-title wow zoomIn" data-wow-duration="800ms ">
                            <span class="text-wrapper">
						    <span class="letters">The Glam Lounge</span>
                            </span>
                        </h1>
                        <a href="javascript:void(0)" class="sec-btn wow slideInRight" 
                         type="button" 
    data-bs-toggle="modal" 
    data-bs-target="#orderModal"
                        data-wow-duration="800ms">Order Now </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= ORDER FORM MODAL ================= -->
<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0" style="border-radius: 18px; background: #E6F0EF;">
            
            <div class="modal-header border-0" style="background-color: #ba9c72; border-top-left-radius: 18px; border-top-right-radius: 18px;height:70px">
                <h5 class="modal-title text-white fw-bold" id="orderModalLabel">
                    <i class="bi bi-bag-check-fill me-2"></i> Place Your Order
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body px-4 py-4">
                
                <form id="orderForm" class="needs-validation" novalidate style="display: block;">
                    @csrf 
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Full Name</label>
                            <input type="text" class="form-control form-control-lg shadow-sm" name="name" placeholder="Enter your name" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Email Address</label>
                            <input type="email" class="form-control form-control-lg shadow-sm" name="email" placeholder="Enter your email" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Phone Number</label>
                            <input type="text" class="form-control form-control-lg shadow-sm" name="phone" placeholder="Enter phone number" required>
                        </div>
                        
                        <div class="col-md-6">
                            <select class="form-control form-control-lg shadow-sm" name="product" required>
    <option value="">-- Select Product --</option>
    @foreach($products as $product)
        <option value="{{ $product->proname }}">{{ $product->proname }}</option>
    @endforeach
</select>
   </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Quantity</label>
                            <input type="number" class="form-control form-control-lg shadow-sm" name="quantity" min="1" value="1" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Delivery Address</label>
                            <textarea class="form-control form-control-lg shadow-sm" name="address" rows="3" placeholder="Enter delivery address" required></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="button" id="submitOrderBtn" class="btn btn-theme w-100 py-3 fw-bold fs-5">
                            <i class="bi bi-send-fill me-2"></i> Submit Order
                        </button>
                    </div>
                </form>

                <div id="successMessageContainer" style="display: none; text-align: center; padding: 50px 0;">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    <h3 class="mt-3 text-success fw-bold">Order Received!</h3>
                    <p class="fs-5" id="successText" style ="color:black !important">Aapka Order Safaltapoorvak Darj Ho Gaya Hai! Jald Hi Aap Se Sampark Kiya Jaayega.</p>
                    <button type="button" class="btn btn-secondary mt-3" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
            
        </div>
    </div>
</div>

    <!-- End Main Banner -->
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
    <!-- Discount -->
 <section class="discount" id="discount" style="position: relative; background-image: url(./assets/images/pic-10.jpg); background-size: cover; background-position: center;">
    <!-- Overlay -->
    <div class="overlay"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-6"></div>
            <div class="col-lg-6 text-center">
                <div class="discount-text">
                    <h2 class="ml4">
                        <span class="letters letters-1">Beauty Essentials</span>
                        <span class="letters letters-2">50%</span>
                        <span class="letters letters-3">Off!</span>
                    </h2>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- End Discount -->
        <!-- Services -->
    <section class="services" id="services">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="title">
                        <h2 class="h2-title wow fadeInLeftBig" data-wow-duration="800ms">Services</h2>
                        <h3 class="h3-title">Explore Our Services</h3>
                    </div>
                </div>

            </div>
            <div class="for-desk">

                <div class="row">
                    <div class="col-lg-6">
                        <div class="services-box wow fadeInLeftBig">
                            <div class="service-content">
                                <div class="service-image" style="background-image: url(./assets/images/replacement.jpg);">
                                    <h3 class="number">02</h3>
                                </div>
                                <div class="service-btn">
                                    <a href="javascript:void(0)" class="service-tag">Easy Replacement</a>
                                    <a href="javascript:void(0)" class="explore">explore
	    								<span><i class="fa fa-angle-right" aria-hidden="true"></i></span>
	    							</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="services-box box-1 wow fadeInRightBig">
                            <div class="service-content">
                                <div class="service-image" style="background-image: url(./assets/images/premium.jpg);">
                                    <h3 class="number">01</h3>
                                </div>
                                <div class="service-btn">
                                    <a href="javascript:void(0)" class="service-tag">Premium Packaging</a>
                                    <a href="javascript:void(0)" class="explore">explore
	    								<span><i class="fa fa-angle-right" aria-hidden="true"></i></span>
	    							</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="for-desk">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="services-box wow fadeInLeftBig">
                            <div class="service-content">
                                <div class="service-image" style="background-image: url(./assets/images/service-4.jpg);">
                                    <h3 class="number">03</h3>
                                </div>
                                <div class="service-btn">
                                    <a href="javascript:void(0)" class="service-tag">Exchange Guarantee</a>
                                    <a href="javascript:void(0)" class="explore">explore
	    								<span><i class="fa fa-angle-right" aria-hidden="true"></i></span>
	    							</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="services-box box-4 wow fadeInRightBig">
                            <div class="service-content">
                                <div class="service-image" style="background-image: url(./assets/images/delievery.jpg);">
                                    <h3 class="number">04</h3>
                                </div>
                                <div class="service-btn">
                                    <a href="javascript:void(0)" class="service-tag">1-Day Delivery</a>
                                    <a href="javascript:void(0)" class="explore">explore
	    								<span><i class="fa fa-angle-right" aria-hidden="true"></i></span>
	    							</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="for-mobile">
                <div class="row">

                    <div class="col-lg-6">
                        <div class="services-box box-1 wow fadeInRightBig">
                            <div class="service-content">
                                <div class="service-image" style="background-image: url(./assets/images/services-3.jpg);">
                                    <h3 class="number">01</h3>
                                </div>
                                <div class="service-btn">
                                    <a href="javascript:void(0)" class="service-tag">Professional Makeup</a>
                                    <a href="javascript:void(0)" class="explore">explore
    								<span><i class="fa fa-angle-right" aria-hidden="true"></i></span>
    							</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Services -->
<!-- service provide -->
<section class="service-provide" id="service-provide" style="background-image: url(./assets/images/explore-bg.jpg);">
    <div class="container">
        <div class="row">
            <!-- Box 1 -->
            <div class="col-lg-4">
                <div class="service-provide-box wow fadeInLeftBig">
                    <div class="service-img" style="background-image: url(./assets/images/icons/cosmetics.png);">
                    </div>
                    <h3>Luxury Cosmetics</h3>
                    <div class="overflow-text">
                        <p>Enhance your natural beauty with our premium range of
                             cosmetics — from glowing foundations to long-lasting
                              lips.</p>
                    </div>
                </div>
            </div>

            <!-- Box 2 -->
            <div class="col-lg-4">
                <div class="service-provide-box wow zoomIn">
                    <div class="service-img" style="background-image: url(./assets/images/icons/jewellery.png);">
                    </div>
                    <h3>Elegant Jewellery</h3>
                    <div class="overflow-text">
                        <p>Discover timeless pieces crafted with love — elegant necklaces, rings, and earrings that add sparkle to every occasion.</p>
                    </div>
                </div>
            </div>

            <!-- Box 3 -->
            <div class="col-lg-4">
                <div class="service-provide-box wow fadeInRightBig">
                        <div class="service-img" style="background-image: url(./assets/images/icons/highlights.png);">
                    </div>
                    <h3>Skin & Glow Care</h3>
                    <div class="overflow-text">
                        <p>Experience flawless radiance with our gentle skincare essentials
                             — keeping your skin hydrated, and glowing naturally.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End service provide -->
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
    <!-- Start Working Hours -->
    <section class="working-hours" id="working-hours">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="title">
                        <h2 class="h2-title wow fadeInLeftBig" data-wow-duration="800ms">Working</h2>
                        <h3 class="h3-title">Working Hours</h3>
                    </div>
                </div>
            </div>
            <div class="working-schedule ">
                <div class="row">
                    <div class="col-lg-6 order-lg-1 order-2 wow fadeInLeftBig">
                        <div class="time-schedule">
                            <span class="day">Working Days</span>
                            <span class="line"></span>
                            <span class="time">9am-9pm</span>
                        </div>
                        <div class="time-schedule">
                            <span class="day">saturday</span>
                            <span class="line"></span>
                            <span class="time">10am-8pm</span>
                        </div>
                        <div class="time-schedule">
                            <span class="day">Sunday</span>
                            <span class="line"></span>
                            <span class="time">Closed</span>
                        </div>
                        <div class="small-text">
                            <span>*</span>
    <p>Our team is here to bring out your inner beauty with premium care and attention. Visit us during working hours to experience luxury makeup services and timeless jewellery that defines elegance.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-2 order-1 wow fadeInRightBig">
                        <div id="timedate">
                            <a id="mon">January</a>
                            <a id="d">1</a>,
                            <a id="y">0</a><br />
                            <a id="h">12</a> :
                            <a id="m">00</a>:
                            <a id="s">00</a>:
                            <a id="mi">000</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Working Hours -->
    <!-- Gallery -->
    <section class="gallery" id="gallery">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="title">
                        <h2 class="h2-title wow zoomIn" data-wow-duration="800ms">Beauty</h2>
                        <h3 class="h3-title ">gallery</h3>
                    </div>
                </div>
            </div>
            <div class="gallery-slider for-desk wow zoomIn">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="gallery-img">
                            <a href="assets/images/pic-1.jpg" data-fancybox="gallery">

                                <div class="img" style="background-image: url(./assets/images/pic-1.jpg);">

                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="gallery-img sec-img" style="position: absolute; top: 0;left: 0;z-index: 2;">
                            <a href="assets/images/product-2.jpg" data-fancybox="gallery">
                                <div class="img" style="background-image: url(./assets/images/product-2.jpg);">

                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="gallery-img">
                            <a href="assets/images/pic-3.jpg" data-fancybox="gallery">
                                <div class="img" style="background-image: url(./assets/images/pic-3.jpg);">

                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="gallery-img">
                            <a href="assets/images/product-3.jpg" data-fancybox="gallery">
                                <div class="img" style="background-image: url(./assets/images/product-3.jpg);">

                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4"></div>
                    <div class="col-lg-4">
                        <div class="gallery-img">
                            <a href="assets/images/footer-2.jpg" data-fancybox="gallery">
                                <div class="img" style="background-image: url(./assets/images/footer-2.jpg);">

                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="for-mobile">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="gallery-img wow zoomIn">
                            <a href="assets/images/gallery-img3.jpg" data-fancybox="gallery">
                                <div class="img" style="background-image: url(./assets/images/gallery-img5.jpg);">

                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Gallery -->
 


   @endsection