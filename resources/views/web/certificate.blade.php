@extends('web.template.master')

@section('content')
    <style>
        /* CERTIFICATE AREA */
        .certificate-area {
            padding: 60px 0;
            background: #f5f5f5;
        }

        .certificate-card {
            background: #fff;
            border: 1px solid #d5d5d5;
            border-radius: 8px;
            padding: 25px 30px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .certificate-header {
            padding: 10px 0;
            /* margin-bottom: 10px; */
            border-bottom: 2px solid #000;
            text-align: center;
            background-color: #80808024;
            border-radius: 10px;
        }

        .logo-left img {
            max-height: 150px;
            width: 450px;
            padding-bottom: 10px;

        }



        /* Company Info */
        .company-info {
            text-align: center;
            margin-bottom: 15px;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #000;
            margin-bottom: 2px;
        }

        .company-tagline {
            font-size: 12px;
            color: #333;
            margin-bottom: 2px;
        }

        .company-address {
            font-size: 15px;
            color: #555;
            line-height: 1.3;
        }

        /* Title */
        .certificate-title {
            text-align: center;
            font-weight: bold;
            margin: 15px 0;
            letter-spacing: 1px;
            display: inline-block;
            padding-bottom: 4px;
            color: #000;
            font-size: 18px;
            width: 100%;
            text-decoration: underline;
        }

        /* Body */
        .certificate-body {
            display: flex;
            justify-content: space-between;
            margin: 10px;
            align-items: flex-start;
        }

        .left-details {
            flex: 1;
            padding-right: 20px;
        }

        .left-details p {
            font-size: 13px;
            margin-bottom: 5px;
            display: flex;
            justify-content: space-between;
        }

        .left-details strong {
            font-weight: 600;
            color: #000;
            min-width: 180px;
        }

        .left-details span {
            text-align: right;
            flex: 1;
        }

        .remark {
            color: #0b4aa0;
            font-weight: bold;
        }

        /* Image */
        .right-image {
            width: 140px;
        }

        .right-image img {
            width: 100%;
            border: 1px solid #ddd;
            padding: 5px;
        }

        /* Footer */
        .certificate-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .certificate-footer img {
            max-height: 40px;
        }

        /* TERMS & CONDITIONS */
        .terms-area {
            padding: 40px 0 60px;
            background: #f5f5f5;
        }

        .terms-card {
            background: #fff;
            border: 1px solid #e1e1e1;
            border-radius: 8px;
            padding: 25px 30px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .terms-title {
            color: #000;
            font-weight: bold;
            margin-bottom: 15px;
            font-size: 16px;
        }

        /* List */
        .terms-list {
            padding-left: 18px;
        }

        .terms-list li {
            color: #000;
            font-size: 12px;
            line-height: 1.4;
            margin-bottom: 6px;
        }

        /* Footer */
        .terms-footer {
            margin-top: 15px;
            font-size: 11px;
            color: #000;
            text-align: left;
            line-height: 1.4;
        }

        /* Brand */
        .terms-brand {
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }

        .terms-brand span {
            color: #2b7a2b;
        }

        .terms-brand .to {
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
                                <li class="breadcrumb-item active">Certificate</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CERTIFICATE SECTION --}}
    <div class="certificate-area">
        <div class="container">
            <div class="certificate-card">

                {{-- Header --}}
                <div class="certificate-header">
                    <div class="logo-left">
                        <img src="{{ asset('assets/gems/logo-cer.png') }}" alt="">
                    </div>
                    <div class="company-address">
                        Ganeshguri, Guwahati, Assam, India
                    </div>

                    {{-- <div class="logo-right">
                        <span style="font-size: 11px; display: block; margin-bottom: 2px;">Ordered By:</span>
                        <img src="{{ asset('images/ebuygems.png') }}" alt="eBuyGems">
                    </div> --}}
                </div>



                <h2 class="certificate-title">CERTIFICATE</h2>

                {{-- Body --}}
                <div class="certificate-body">
                    <div class="left-details">
                        <p><strong>Certificate No.</strong> <span>12345678</span></p>
                        <p><strong>Quality</strong> <span>BETTER</span></p>
                        <p><strong>Quantity</strong> <span>8 Cts</span></p>
                        <p><strong>Rate</strong> <span>800.00 Per Cts</span></p>
                        <p><strong>Amount</strong> <span>5000.00</span></p>
                        <p><strong>Metal And Making Charges</strong> <span>0.00</span></p>
                        <p><strong>Gross Amount</strong> <span>5000.00 (Round Off)</span></p>
                        <p><strong>Remark</strong>
                            <span class="remark">GEMS STONE</span>
                        </p>
                    </div>

                    <div class="right-image">
                        <img src="{{ asset('assets/gems/product/2.png') }}" alt="Gem Stone">
                    </div>
                </div>

                {{-- Footer --}}
                <div class="terms-brand">
                    <span>Mines</span> <span class="to">to</span> <span>Market</span>
                </div>

            </div>

            {{-- TERMS & CONDITIONS --}}
            <div class="terms-area">
                <div class="container">
                    <div class="terms-card">
                        <h4 class="terms-title">Term & Condition :</h4>

                        <ol class="terms-list">
                            <li>
                                Good quality & better quality, supplied by us have no refund and no exchange basis.
                            </li>
                            <li>
                                Any other quality will be exchange within 7 working days.
                            </li>
                            <li>
                                Any other quality will be return within 7 working days after deduction of
                                <strong>25%</strong> of full amount paid by the buyer.
                            </li>
                            <li>
                                Ordered rings of gems will not be taken back or exchange under any circumstances.
                            </li>
                            <li>
                                In our lab report we authenticates and gives guarantee about stone nature i.e.
                                natural stone and other description like weight, colour, shape etc. but we shall
                                not be responsible in any aspect about categorisation of gem stone mentioned on
                                report as per verdict of firm/company or person who gets report from our laboratory.
                            </li>
                            <li>
                                If any precious or semi precious stone supplied by the company fails the special
                                test (Lab test) of <strong>THE GEOLOGICAL SURVEY OF INDIA</strong>, the company
                                guarantee to return the full amount paid by the buyer.
                            </li>
                            <li>
                                All subject to Jaipur Jurisdiction.
                            </li>
                        </ol>

                        <div class="terms-footer">
                            <p>
                                8-9, Goswami Bhawan, 1258 Khawalon Ka Chowk, Gopal Ji Ka Rasta, Johari Bazar,
                                Jaipur – 302003 (Raj.)
                            </p>
                            <p>
                                www.ebuygems.com | Ph: 0141-4001783, +91-9468789494
                            </p>
                        </div>

                        <div class="terms-brand">
                            <span>Mines</span> <span class="to">to</span> <span>Market</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
