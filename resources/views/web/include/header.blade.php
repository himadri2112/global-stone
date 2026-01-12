<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Global Gems Stone</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/gems/logo.png') }}">



    <link href="https://fonts.googleapis.com/css?family=Lato:300,300i,400,400i,700,900" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <!-- Pe-icon-7-stroke CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/pe-icon-7-stroke.css') }}">
    <!-- Font-awesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/font-awesome.min.css') }}">
    <!-- Slick slider css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/slick.min.css') }}">
    <!-- animate css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/animate.css') }}">
    <!-- Nice Select css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/nice-select.css') }}">
    <!-- jquery UI css -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/jqueryui.min.css') }}">
    <!-- main style css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

</head>

<body>
    <!-- Start Header Area -->
    <header class="header-area">
        <!-- main header start -->
        <div class="main-header d-none d-lg-block">
            <!-- header top start -->
            <div class="header-top bg-gray">
                <div class="container">
                    <div class="row align-items-center">

                        <!-- Left: Trust Message -->
                        <div class="col-lg-6 col-md-6">
                            <div class="welcome-message">
                                <p>
                                    <i class="fa fa-certificate"></i>
                                    Certified Natural Gemstones | Astrology Expert Verified
                                </p>
                            </div>
                        </div>

                        <!-- Right: Contact & CTA -->
                        <div class="col-lg-6 col-md-6 text-right">
                            <div class="header-top-settings">
                                <ul class="nav align-items-center justify-content-end">

                                    <li class="contact-item">
                                        <i class="fa fa-phone"></i>
                                        <a href="tel:+91XXXXXXXXXX">+91 XXXXX XXXXX</a>
                                    </li>

                                    <li class="contact-item">
                                        <i class="fa fa-whatsapp"></i>
                                        <a href="https://wa.me/91XXXXXXXXXX" target="_blank">
                                           &nbsp; WhatsApp Consultation
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- header top end -->

            <!-- header middle area start -->
            <div class="header-main-area sticky">
                <div class="container">
                    <div class="row align-items-center position-relative">

                        <!-- start logo area -->
                        <div class="col-lg-3">
                            <div class="logo">
                                <a href="index-3.html">
                                    <img src="{{ asset('assets/gems/logo2.png') }}" alt="Brand Logo">
                                </a>
                            </div>
                        </div>
                        <!-- start logo area -->

                        <!-- main menu area start -->
                        <div class="col-lg-9 position-static">
                            <div class="main-menu-area">
                                <div class="main-menu">
                                    <!-- main menu navbar start -->
                                    <nav class="desktop-menu">
                                        <ul>
                                            <li class="active">
                                                <a href="{{ route('web.index') }}">Home</a>
                                            </li>

                                            <li>
                                                <a href="{{ route('web.about') }}">About Us</a>
                                            </li>

                                            <li>
                                                <a href="#">Gemstones <i class="fa fa-angle-down"></i></a>
                                                <ul class="dropdown">
                                                    <li><a href="{{ route('web.product') }}">Certified Gemstones</a></li>
                                                    <li><a href="#">Astrology Gemstones</a></li>
                                                </ul>
                                            </li>

                                            <li>
                                                <a href="{{ route('web.lab') }}">Lab Test & Certification</a>
                                            </li>

                                            <li>
                                                <a href="{{ route('web.testimonial') }}">Testimonials</a>
                                            </li>

                                            <li>
                                                <a href="#">Knowledge Center</a>
                                            </li>

                                            <li>
                                                <a href="{{ route('web.contact') }}">Contact</a>
                                            </li>
                                        </ul>
                                    </nav>
                                    <!-- main menu navbar end -->
                                </div>
                            </div>
                        </div>
                        <!-- main menu area end -->

                        <!-- mini cart area start -->


                    </div>
                </div>
            </div>
            <!-- header middle area end -->
        </div>
        <!-- main header start -->

        <!-- mobile header start -->
        <!-- mobile header start -->
        <div class="mobile-header d-lg-none d-md-block sticky">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="mobile-main-header">

                            <div class="mobile-logo">
                                <a href="{{ route('web.index') }}">
                                    <img src="{{ asset('assets/gems/logo2.png') }}" alt="Global Gems Point">
                                </a>
                            </div>

                            <div class="mobile-menu-toggler">
                                <button class="mobile-menu-btn">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- mobile header end -->
        <!-- mobile header end -->

        <!-- offcanvas mobile menu start -->
        <!-- off-canvas menu start -->
        <aside class="off-canvas-wrapper">
            <div class="off-canvas-overlay"></div>
            <div class="off-canvas-inner-content">
                <div class="btn-close-off-canvas">
                    <i class="pe-7s-close"></i>
                </div>

                <div class="off-canvas-inner">
                    <!-- search box start -->
                    {{-- <div class="search-box-offcanvas">
                        <form>
                            <input type="text" placeholder="Search Here...">
                            <button class="search-btn"><i class="pe-7s-search"></i></button>
                        </form>
                    </div> --}}
                    <!-- search box end -->

                    <!-- mobile menu start -->
                    <div class="mobile-navigation">

                        <!-- mobile menu navigation start -->
                        <nav>
                            <ul class="mobile-menu">

                                <li>
                                    <a href="{{ route('web.index') }}">Home</a>
                                </li>

                                <li>
                                    <a href="#">About Us</a>
                                </li>

                                <li class="menu-item-has-children">
                                    <a href="#">Gemstones</a>
                                    <ul class="dropdown">
                                        <li><a href="#">All Gemstones</a></li>
                                        <li><a href="#">Certified Gemstones</a></li>
                                        <li><a href="#">Astrology Gemstones</a></li>
                                    </ul>
                                </li>

                                <li>
                                    <a href="#">Lab Test & Certification</a>
                                </li>

                                <li>
                                    <a href="#">Testimonials</a>
                                </li>

                                <li>
                                    <a href="#">Knowledge Center</a>
                                </li>

                                <li>
                                    <a href="#">Contact</a>
                                </li>

                            </ul>
                        </nav>

                        <!-- mobile menu navigation end -->
                    </div>
                    <!-- mobile menu end -->

                   

                    <!-- offcanvas widget area start -->
                    <div class="offcanvas-widget-area">
                        <div class="off-canvas-contact-widget">
                            <ul>
                                <li><i class="fa fa-mobile"></i>
                                    <a href="#">0123456789</a>
                                </li>
                                <li><i class="fa fa-envelope-o"></i>
                                    <a href="#">info@yourdomain.com</a>
                                </li>
                            </ul>
                        </div>
                        <div class="off-canvas-social-widget">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-pinterest-p"></i></a>
                            <a href="#"><i class="fa fa-linkedin"></i></a>
                            <a href="#"><i class="fa fa-youtube-play"></i></a>
                        </div>
                    </div>
                    <!-- offcanvas widget area end -->
                </div>
            </div>
        </aside>
        <!-- off-canvas menu end -->
        <!-- offcanvas mobile menu end -->
    </header>
    <!-- end Header Area -->

    <main>


        <a href="https://api.whatsapp.com/send?phone=919876543210" class="whatsapp-button" target="_blank;">
   <i class="fa fa-whatsapp"></i>
</a>


