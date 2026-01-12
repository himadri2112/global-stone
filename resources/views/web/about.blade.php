 @extends('web.template.master')

 @section('content')
     <div class="breadcrumb-area">
         <div class="container">
             <div class="row">
                 <div class="col-12">
                     <div class="breadcrumb-wrap">
                         <nav aria-label="breadcrumb">
                             <ul class="breadcrumb">
                                 <li class="breadcrumb-item">
                                     <a href="{{ route('web.index') }}">
                                         <i class="fa fa-home"></i> Home
                                     </a>
                                 </li>
                                 <li class="breadcrumb-item active">About</li>
                             </ul>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </div>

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



     <div class="choosing-area section-padding pt-50">
         <div class="container">
             <div class="row">
                 <div class="col-12">
                     <div class="section-title text-center">
                         <h2 class="title">Why Choose Us</h2>
                         <p>Authentic gemstones crafted with trust, quality, and expertise</p>
                     </div>
                 </div>
             </div>
             <div class="row mbn-30">
                 <div class="col-lg-4 col-md-4">
                     <div class="single-choose-item text-center mb-30">
                         <i class="fa fa-certificate"></i>
                         <h4>100% Certified Gemstones</h4>
                         <p>All our gemstones are lab-tested and certified for authenticity, quality, and purity.</p>
                     </div>
                 </div>
                 <div class="col-lg-4 col-md-4">
                     <div class="single-choose-item text-center mb-30">
                         <i class="fa fa-check-square-o"></i>
                         <h4>Handpicked Premium Quality</h4>
                         <p>Each gemstone is carefully selected by experts to ensure superior cut, color, and clarity.</p>
                     </div>
                 </div>
                 <div class="col-lg-4 col-md-4">
                     <div class="single-choose-item text-center mb-30">
                         <i class="fa fa-lock"></i>
                         <h4>Secure & Trusted Shopping</h4>
                         <p>We offer secure payments, insured delivery, and dedicated customer support you can trust.</p>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
