@extends('web.template.master')
@section('content')
    <section class="slider-area">
        <div class="hero-slider-active slick-arrow-style slick-arrow-style_hero slick-dot-style">
            <!-- single slider item start -->
            <div class="hero-single-slide hero-overlay">
                <div class="hero-slider-item bg-img" data-bg="{{ asset('assets/gems/banner/1.png') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="hero-slider-content slide-1">
                                    <h2 class="slide-title">
                                        Certified <span>Natural Gemstones</span>
                                    </h2>
                                    <h4 class="slide-desc">
                                        Lab Tested • Authentic • Astrology Approved
                                    </h4>
                                    <a href="#" class="btn btn-hero">
                                        Reach Us
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single slider item end -->

            <!-- single slider item start -->
            <div class="hero-single-slide hero-overlay">
                <div class="hero-slider-item bg-img" data-bg="{{ asset('assets/gems/banner/2.png') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="hero-slider-content slide-2">
                                    <h2 style="color: white;" class="slide-title">
                                        Get the <span>Right Gemstone</span>
                                    </h2>
                                    <h4 style="color: white;" class="slide-desc">
                                        Personalized Astrology-Based Recommendations
                                    </h4>
                                    <a href="#" class="btn btn-hero">
                                        Reach Us
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single slider item start -->

            <!-- single slider item start -->
            <div class="hero-single-slide hero-overlay">
                <div class="hero-slider-item bg-img" data-bg="{{ asset('assets/gems/banner/3.png') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="hero-slider-content slide-3">
                                    <h2 style="color: white;" class="slide-title">
                                        Trusted <span>Gemstone Certification</span>
                                    </h2>
                                    <h4 style="color: white;" class="slide-desc">
                                        Auto-Generated Lab Reports with Every Stone
                                    </h4>
                                    <a href="certification.html" class="btn btn-hero">
                                        View Certification Process
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- single slider item start -->
        </div>
    </section>
    <section class="about-us section-padding pb-0">
        <div class="container">
            <div class="row">
                <!-- Content -->
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2 class="about-title">About Global Gems Point</h2>

                        <h5 class="about-sub-title">
                            Trusted Source for Certified Natural Gemstones & Astrology Guidance
                        </h5>

                        <p>
                            Global Gems Point is a professional gemstone consultancy and supply platform
                            specializing in <strong>natural, lab-tested, and astrology-recommended gemstones</strong>.
                            We combine traditional astrological knowledge with modern gemstone testing standards
                            to deliver stones that are authentic, effective, and reliable.
                        </p>

                        <p>
                            Every gemstone offered by Global Gems Point undergoes strict quality evaluation and
                            comes with a <strong>detailed certification report</strong> covering weight, shape,
                            color, optical properties, and authenticity. Our mission is to help clients choose
                            the <strong>right gemstone for the right purpose</strong> through transparent processes
                            and expert consultation.
                        </p>

                    </div>
                </div>

                <!-- Image -->
                <div class="col-lg-6">
                    <div class="about-thumb">
                        <img src="{{ asset('assets/gems/about.jpg') }}" alt="About Global Gems Point" class="pic">
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="product-area section-padding">
        <div class="container">

            <!-- Section Title -->
            <div class="row">
                <div class="col-12">
                    <div class="section-title text-center">
                        <h2 class="title">Our Certified Gemstones</h2>
                        <p class="sub-title">
                            Natural • Lab Tested • Astrology Recommended
                        </p>
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-item text-center">
                        <figure class="product-thumb">
                            <a href="product-details.html">
                                <img src="assets/gems/product/1.png" alt="Ruby Gemstone">
                            </a>
                        </figure>
                        <div class="product-caption">
                            <h6 class="product-name">Ruby (Manik)</h6>
                            <p class="product-meta">Planet: Sun • Certification Included</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                Consult for This Stone
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-item text-center">
                        <figure class="product-thumb">
                            <a href="product-details.html">
                                <img src="assets/gems/product/2.png" alt="Blue Sapphire">
                            </a>
                        </figure>
                        <div class="product-caption">
                            <h6 class="product-name">Blue Sapphire (Neelam)</h6>
                            <p class="product-meta">Planet: Saturn • Lab Certified</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                Consult for This Stone
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-item text-center">
                        <figure class="product-thumb">
                            <a href="product-details.html">
                                <img src="assets/gems/product/3.png" alt="Yellow Sapphire">
                            </a>
                        </figure>
                        <div class="product-caption">
                            <h6 class="product-name">Yellow Sapphire (Pukhraj)</h6>
                            <p class="product-meta">Planet: Jupiter • Authentic Report</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                Consult for This Stone
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-item text-center">
                        <figure class="product-thumb">
                            <a href="product-details.html">
                                <img src="assets/gems/product/2.png" alt="Blue Sapphire">
                            </a>
                        </figure>
                        <div class="product-caption">
                            <h6 class="product-name">Blue Sapphire (Neelam)</h6>
                            <p class="product-meta">Planet: Saturn • Lab Certified</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">
                                Consult for This Stone
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- product area end -->

    <!-- product banner statistics area start -->
    <section class="product-banner-statistics">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="product-banner-carousel slick-row-10">

                        <!-- Ruby -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="##ruby">
                                    <img src="assets/gems/b/1.png" alt="Ruby Gemstone">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3">
                                        <a href="##ruby">Ruby (Sun)</a>
                                    </h5>
                                </div>
                            </figure>
                        </div>

                        <!-- Blue Sapphire -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="##blue-sapphire">
                                    <img src="assets/gems/b/2.png" alt="Blue Sapphire">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3">
                                        <a href="##blue-sapphire">Blue Sapphire (Saturn)</a>
                                    </h5>
                                </div>
                            </figure>
                        </div>

                        <!-- Yellow Sapphire -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="##yellow-sapphire">
                                    <img src="assets/gems/b/3.png" alt="Yellow Sapphire">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3">
                                        <a href="##yellow-sapphire">Yellow Sapphire (Jupiter)</a>
                                    </h5>
                                </div>
                            </figure>
                        </div>

                        <!-- Emerald -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="##emerald">
                                    <img src="assets/gems/b/4.png" alt="Emerald Gemstone">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3">
                                        <a href="##emerald">Emerald (Mercury)</a>
                                    </h5>
                                </div>
                            </figure>
                        </div>

                        <!-- Hessonite -->
                        <div class="banner-slide-item">
                            <figure class="banner-statistics">
                                <a href="##hessonite">
                                    <img src="assets/gems/b/5.png" alt="Hessonite Gemstone">
                                </a>
                                <div class="banner-content banner-content_style2">
                                    <h5 class="banner-text3">
                                        <a href="##hessonite">Hessonite (Rahu)</a>
                                    </h5>
                                </div>
                            </figure>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- product banner statistics area end -->


    <!-- testimonial area start -->
    <section class="testimonial-area section-padding bg-img" data-bg="assets/img/testimonial/testimonials-bg.jpg">
        <div class="container">

            <!-- Section Title -->
            <div class="row">
                <div class="col-12">
                    <div class="section-title text-center">
                        <h2 class="title">Client Testimonials</h2>
                        <p class="sub-title">Real experiences with certified gemstones</p>
                    </div>
                </div>
            </div>

            <!-- Testimonials -->
            <div class="row">
                <div class="col-12">
                    <div class="testimonial-thumb-wrapper">
                        <div class="testimonial-thumb-carousel">
                            <!-- <div class="testimonial-thumb">
                                    <img src="assets/img/testimonial/client-1.png" alt="Client testimonial">
                                </div>
                                <div class="testimonial-thumb">
                                    <img src="assets/img/testimonial/client-2.png" alt="Client testimonial">
                                </div>
                                <div class="testimonial-thumb">
                                    <img src="assets/img/testimonial/client-3.png" alt="Client testimonial">
                                </div>
                                <div class="testimonial-thumb">
                                    <img src="assets/img/testimonial/client-4.png" alt="Client testimonial">
                                </div> -->
                        </div>
                    </div>

                    <div class="testimonial-content-wrapper">
                        <div class="testimonial-content-carousel">

                            <!-- Testimonial 1 -->
                            <div class="testimonial-content">
                                <p>
                                    I consulted Global Gems Point for a career-related gemstone.
                                    The recommendation was accurate, the stone was certified,
                                    and I received complete guidance on how to wear it.
                                    I noticed positive changes within weeks.
                                </p>
                                <div class="ratings">
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                </div>
                                <h5 class="testimonial-author">Rohit Sharma</h5>
                            </div>

                            <!-- Testimonial 2 -->
                            <div class="testimonial-content">
                                <p>
                                    What I appreciated most was the transparency.
                                    The gemstone came with a proper lab certificate
                                    and the astrologer explained everything clearly.
                                    Highly professional service.
                                </p>
                                <div class="ratings">
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                </div>
                                <h5 class="testimonial-author">Anjali Verma</h5>
                            </div>

                            <!-- Testimonial 3 -->
                            <div class="testimonial-content">
                                <p>
                                    I was unsure about wearing a gemstone before consultation.
                                    Global Gems Point guided me correctly based on my horoscope
                                    and ensured the stone was natural and certified.
                                    I feel more confident and balanced now.
                                </p>
                                <div class="ratings">
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                </div>
                                <h5 class="testimonial-author">Suresh Patel</h5>
                            </div>

                            <!-- Testimonial 4 -->
                            <div class="testimonial-content">
                                <p>
                                    Excellent experience from consultation to delivery.
                                    The gemstone quality, certification report, and wearing
                                    instructions were all handled professionally.
                                    I strongly recommend Global Gems Point.
                                </p>
                                <div class="ratings">
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                    <span><i class="fa fa-star"></i></span>
                                </div>
                                <h5 class="testimonial-author">Neha Gupta</h5>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- testimonial area end -->

    <section class="section-padding">
        <div class="container">

            <!-- Section Title -->
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="title">Our YouTube Videos</h2>
                    <p class="sub-title">Gemstone knowledge, certification & expert guidance</p>
                </div>
            </div>

            <!-- Video Grid -->
            <div class="row justify-content-center">



                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="video-card">
                        <div class="video-wrapper">
                            <iframe width="100%" height="315"
                                src="https://www.youtube.com/embed/ZYmsJDHAj1E?si=VQEu3RMqGVVUaPKz"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="video-card">
                        <div class="video-wrapper">
                            <iframe width="100%" height="315"
                                src="https://www.youtube.com/embed/ZYmsJDHAj1E?si=VQEu3RMqGVVUaPKz"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- brand logo area start -->
    <div class="brand-logo section-padding pt-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="brand-logo-carousel slick-row-10 slick-arrow-style">
                        <!-- single brand start -->
                        <div class="brand-item">
                            <a href="#">
                                <img src="assets/img/brand/1.png" alt="">
                            </a>
                        </div>
                        <!-- single brand end -->

                        <!-- single brand start -->
                        <div class="brand-item">
                            <a href="#">
                                <img src="assets/img/brand/2.png" alt="">
                            </a>
                        </div>
                        <!-- single brand end -->

                        <!-- single brand start -->
                        <div class="brand-item">
                            <a href="#">
                                <img src="assets/img/brand/3.png" alt="">
                            </a>
                        </div>
                        <!-- single brand end -->

                        <!-- single brand start -->
                        <div class="brand-item">
                            <a href="#">
                                <img src="assets/img/brand/4.png" alt="">
                            </a>
                        </div>
                        <!-- single brand end -->

                        <!-- single brand start -->
                        <div class="brand-item">
                            <a href="#">
                                <img src="assets/img/brand/5.png" alt="">
                            </a>
                        </div>
                        <!-- single brand end -->

                        <!-- single brand start -->
                        <div class="brand-item">
                            <a href="#">
                                <img src="assets/img/brand/6.png" alt="">
                            </a>
                        </div>
                        <!-- single brand end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
