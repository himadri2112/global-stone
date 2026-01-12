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
                                 <li class="breadcrumb-item active">Product Details</li>
                             </ul>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <div class="shop-main-wrapper section-padding">
         <div class="container">
             <div class="row">
                 <div class="col-lg-3 order-2 order-lg-1">
                     <aside class="sidebar-wrapper">
                         <!-- single sidebar start -->
                         <div class="sidebar-single">
                             <h5 class="sidebar-title">type</h5>
                             <div class="sidebar-body">
                                 <ul class="shop-categories">
                                     <li><a href="#">type 1 </a></li>
                                     <li><a href="#">type 2 </a></li>
                                     <li><a href="#">type 3 </a></li>
                                     <li><a href="#">type 4 </a></li>
                                 </ul>
                             </div>
                         </div>
                         <div class="sidebar-single">
                             <h5 class="sidebar-title">price</h5>
                             <div class="sidebar-body">
                                 <div class="price-range-wrap">
                                     <div class="price-range" data-min="1" data-max="1000"></div>
                                     <div class="range-slider">
                                         <form action="#" class="d-flex align-items-center justify-content-between">
                                             <div class="price-input">
                                                 <label for="amount">Price: </label>
                                                 <input type="text" id="amount">
                                             </div>
                                             <button class="filter-btn">filter</button>
                                         </form>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <div class="sidebar-single">
                             <h5 class="sidebar-title">color</h5>
                             <div class="sidebar-body">
                                 <ul class="checkbox-container categories-list">
                                     <li>
                                         <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" id="customCheck12">
                                             <label class="custom-control-label" for="customCheck12">black </label>
                                         </div>
                                     </li>
                                     <li>
                                         <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" id="customCheck13">
                                             <label class="custom-control-label" for="customCheck13">red </label>
                                         </div>
                                     </li>
                                     <li>
                                         <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" id="customCheck14">
                                             <label class="custom-control-label" for="customCheck14">blue</label>
                                         </div>
                                     </li>
                                     <li>
                                         <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" id="customCheck11">
                                             <label class="custom-control-label" for="customCheck11">green </label>
                                         </div>
                                     </li>
                                     <li>
                                         <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" id="customCheck15">
                                             <label class="custom-control-label" for="customCheck15">pink </label>
                                         </div>
                                     </li>
                                 </ul>
                             </div>
                         </div>


                     </aside>
                 </div>

                 <div class="col-lg-9 order-1 order-lg-2">
                     <div class="shop-product-wrapper">
                         <div class="shop-product-wrap grid-view row mbn-30">
                             <div class="col-md-4 col-sm-6">
                                 <a href="{{ route('web.product_details') }}">
                                     <div class="product-item">
                                         <figure class="product-thumb">
                                             <a href="{{ route('web.product_details') }}">
                                                 <img class="pri-img" src="{{ asset('assets/img/product/product-2.jpg') }}"
                                                     alt="product">
                                             </a>
                                         </figure>
                                         <div class="product-caption text-center">
                                             <h6 class="product-name">
                                                 <a href="{{ route('web.product_details') }}">Handmade Golden Necklace</a>
                                             </h6>
                                             <div class="price-box">
                                                 <span class="price-regular">₹ 600.00</span>
                                                 <span class="price-old"><del>₹ 700.00</del></span>
                                             </div>
                                         </div>
                                     </div>
                                 </a>
                             </div>
                             <div class="col-md-4 col-sm-6">
                                 <a href="{{ route('web.product_details') }}">
                                     <div class="product-item">
                                         <figure class="product-thumb">
                                             <a href="#">
                                                 <img class="pri-img" src="{{ asset('assets/img/product/product-2.jpg') }}"
                                                     alt="product">
                                             </a>
                                         </figure>
                                         <div class="product-caption text-center">
                                             <h6 class="product-name">
                                                 <a href="#">Handmade Golden Necklace</a>
                                             </h6>
                                             <div class="price-box">
                                                 <span class="price-regular">₹ 600.00</span>
                                                 <span class="price-old"><del>₹ 700.00</del></span>
                                             </div>
                                         </div>
                                     </div>
                                 </a>
                             </div>



                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
