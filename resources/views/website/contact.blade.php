@extends('website.layout.headerFooter')
@section('content')

  <!-- Main Banner -->
    <section class="main-banner" id="main-banner" style="background-image: url(./assets/images/con-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="banner-content text-center">
                        <h1 class="h1-title wow zoomIn" data-wow-duration="800ms ">
                            <span class="text-wrapper">
						    <span class="letters">Contact Us</span>
                            </span>
                        </h1>
       
                    </div>
                </div>
            </div>
        </div>
    </section>
   <footer class="site-footer">
        <div class="footer-top">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-6">
                        <div class=" fadeInLeftBig">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.90248674792
    8!2d67.02166607393525!3d24.867179844991366!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1
    !3m3!1m2!1s0x3eb33e6b1566c46f%3A0x65318f4eb62c7aa8!2sAptech%20Computer%20Education%2
    0Garden%20Center!5e0!3m2!1sen!2s!4v1759
    785810352!5m2!1sen!2s" width="600" height="550" style="border:0;" allowfullscreen=""
     loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="col-lg-6">

                        <div class="contact-form wow fadeInRightBig" id="contact">
                            <div class="title">
                                <h2 class="h2-title">Contact</h2>
                                <h3 class="h3-title">Get in Touch</h3>
                            </div>
                            <div role="form" class="wpcf7" id="wpcf7-f22-o1" lang="en-US" dir="ltr">
                                <div class="screen-reader-response"></div>
<form action="https://api.web3forms.com/submit" method="POST">
        <input type="hidden" name="access_key" value="6ff813ba-010a-451b-b8e8-56bfc1e92a29">
                                    <div style="display: none;">
                                        
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span class="wpcf7-form-control-wrap full-name">
												<input type="text" name="name" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required form-input" aria-required="true" aria-invalid="false" placeholder="Your Name*">
											</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span class="wpcf7-form-control-wrap your-email">
												<input type="email" name="email" value="rimsha2409d@aptechgdn.net" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email form-input" aria-required="true" aria-invalid="false" placeholder="Your Email*">
											</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12"><span class=" your-message"><textarea name="message" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea form-input" aria-invalid="false" placeholder="Your Message"></textarea></span></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="submit-btn">
                                                <button type="submit" class="sec-btn sm-btn">Send Message</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Contact End -->
@endsection