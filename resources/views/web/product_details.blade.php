@extends('web.template.master')

@section('content')
<style>
    .product-title {
        font-weight: 600;
        letter-spacing: 0.4px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eee;
        margin-bottom: 15px;
    }

    .product-details-content p {
        color: #555;
        line-height: 1.7;
        font-size: 15px;
    }

    /* Price */
    .price-box {
        margin-bottom: 18px;
    }

    .price-regular {
        font-weight: 600;
        color: #222;
    }

    .price-old {
        color: #999;
        font-size: 14px;
    }

    .product-details-content ul li {
        padding: 6px 0;
        font-size: 14px;
        color: #444;
    }

    .product-details-content ul li:last-child {
        border-bottom: none;
    }

    .product-details-img img {
        border-radius: 6px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #f1f1f1;
    }

    .product-description {
        background: #fafafa;
        padding: 30px;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .product-description h4 {
        font-weight: 600;
        margin-bottom: 12px;
        color: #222;
        border-left: 3px solid #c9a24d;
        padding-left: 10px;
    }

    .product-description p {
        color: #555;
        line-height: 1.8;
        font-size: 15px;
    }

    .product-description table {
        margin-top: 15px;
        background: #fff;
    }

    .product-description table th {
        width: 35%;
        background: #f5f5f5;
        font-weight: 500;
        font-size: 14px;
    }

    .product-description table td {
        font-size: 14px;
        color: #444;
    }



</style>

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
                                <li class="breadcrumb-item active">Product Details</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Details -->
    <div class="shop-main-wrapper section-padding">
        <div class="container">
            <div class="row">

                <!-- Product Images -->
                <div class="col-lg-5">
                    <div class="product-details-img">
                        <img class="img-fluid mb-3"
                             src="{{ asset('assets/img/product/product-2.jpg') }}"
                             alt="Gemstone">
                       
                    </div>
                </div>

                <!-- Product Content -->
                <div class="col-lg-7">
                    <div class="product-details-content">

                        <h3 class="product-title">Natural Blue Sapphire </h3>

                        <div class="price-box mb-3">
                            <span class="price-regular h4 text-dark">₹ 18,500</span>
                            <span class="price-old ml-2"><del>₹ 22,000</del></span>
                        </div>

                        <p>
                            This **Natural Blue Sapphire (Neelam)** is ethically sourced and
                            expertly cut to enhance brilliance and astrological benefits.
                            Ideal for astrology, jewelry, and spiritual purposes.
                        </p>

                        <ul class="list-unstyled mt-3">
                            <li><strong>Stone Type:</strong> Blue Sapphire</li>
                            <li><strong>Weight:</strong> 5.25 Carat</li>
                            <li><strong>Shape:</strong> Oval</li>
                            <li><strong>Color:</strong> Royal Blue</li>
                            <li><strong>Origin:</strong> Sri Lanka</li>
                        </ul>

                      

                    </div>
                </div>
            </div>

            <!-- Description & Certificate -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="product-description">

                        <h4>Description</h4>
                        <p>
                            Blue Sapphire is known for bringing wisdom, prosperity, and protection.
                            Our gemstones are unheated, untreated, and suitable for astrological use.
                            Each stone is handpicked to ensure superior quality and energy balance.
                            Blue Sapphire is known for bringing wisdom, prosperity, and protection.
                            Our gemstones are unheated, untreated, and suitable for astrological use.
                            Each stone is handpicked to ensure superior quality and energy balance.
                        </p>

                        <h4 class="mt-4">Certification Details</h4>
                        <table class="table table-bordered">
                            <tr>
                                <th>Certification Authority</th>
                                <td>IGI / GIA Approved Lab</td>
                            </tr>
                            <tr>
                                <th>Certificate Number</th>
                                <td>GEM-458921</td>
                            </tr>
                            <tr>
                                <th>Treatment</th>
                                <td>Unheated / Natural</td>
                            </tr>
                            <tr>
                                <th>Authenticity</th>
                                <td>100% Natural Gemstone</td>
                            </tr>
                        </table>

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
