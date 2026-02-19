@extends('website.layout.headerFooter')
@section('content')
<!-- Main Banner -->
    <section class="main-banner" id="main-banner" style="background-image: url(./assets/images/service-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="banner-content text-center">
                        <h1 class="h1-title wow zoomIn" data-wow-duration="800ms ">
                            <span class="text-wrapper">
						    <span class="letters">Services</span>
                            </span>
                        </h1>
       
                    </div>
                </div>
            </div>
        </div>
    </section>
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