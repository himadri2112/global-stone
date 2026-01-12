@extends('web.template.master')

@section('content')
    <style>
        .testimonial-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 25px;
            height: 100%;
            /* border: 2px solid #e6308a1c; */
            transition: all 0.3s ease;
            box-shadow: 1px 1px 12px #e73c902e;
            cursor: pointer;
        }

        .testimonial-card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transform: translateY(-5px);
        }

        .testimonial-card p {
            font-size: 15px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .testimonial-author {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .ratings i {
            color: #f5b301;
            font-size: 14px;
        }
    </style>

    <!-- Breadcrumb -->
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
                                <li class="breadcrumb-item active">Testimonials</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <section class="section-padding">
        <div class="container">



            <!-- Testimonials Grid -->
            <div class="row justify-content-center">

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <p>
                            I consulted Global Gems Point for a career-related gemstone.
                            The recommendation was accurate, certified, and guidance
                            on wearing the stone was excellent.
                        </p>
                        <div class="ratings mb-2">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <h6 class="testimonial-author">Rohit Sharma</h6>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <p>
                            Transparency and professionalism stood out the most.
                            The gemstone came with a lab certificate and complete
                            explanation from the astrologer.
                        </p>
                        <div class="ratings mb-2">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <h6 class="testimonial-author">Anjali Verma</h6>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <p>
                            I was unsure about gemstones before consultation.
                            The guidance was horoscope-based and the stone
                            was natural and certified.
                        </p>
                        <div class="ratings mb-2">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <h6 class="testimonial-author">Suresh Patel</h6>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        <p>
                            Excellent experience from consultation to delivery.
                            The gemstone quality, certification report, and
                            wearing instructions were professional.
                        </p>
                        <div class="ratings mb-2">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i><i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <h6 class="testimonial-author">Neha Gupta</h6>
                    </div>
                </div>

            </div>

        </div>
    </section>
@endsection
