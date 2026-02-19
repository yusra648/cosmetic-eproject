@extends('website.layout.headerFooter')
@section('content')
<!-- Main Banner -->
    <section class="main-banner" id="main-banner" style="background-image: url(./assets/images/gallery-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="banner-content text-center">
                        <h1 class="h1-title wow zoomIn" data-wow-duration="800ms ">
                            <span class="text-wrapper">
						    <span class="letters">Gallery</span>
                            </span>
                        </h1>
       
                    </div>
                </div>
            </div>
        </div>
    </section>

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