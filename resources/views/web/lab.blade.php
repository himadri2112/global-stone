 @extends('web.template.master')

 @section('content')
     <style>
         .product-description ul li {
             color: #555;
             font-size: 14px;
             padding: 4px 0;
         }

         .product-description table th {
             background: #f7f7f7;
             font-weight: 500;
             font-size: 14px;
         }

         .product-description table td {
             font-size: 14px;
             color: #333;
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
                                 <li class="breadcrumb-item active">Lab Test & Certification</li>
                             </ul>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="mb-20">
         <div class="container">
             <div class="row mt-5">
                 <div class="col-12">
                     <div class="product-description">

                         <h4>Lab Test & Certification</h4>

                         <p>
                             Each gemstone is independently tested in a certified gemological laboratory.
                             Advanced gemological instruments and standardized testing procedures are used
                             to ensure authenticity, quality, and natural origin.
                         </p>

                         <ul class="list-unstyled mt-3 mb-4">
                             <li>• Visual & Microscopic Examination</li>
                             <li>• Optical & Refractive Testing</li>
                             <li>• Density & Specific Gravity Analysis</li>
                             <li>• Identification of Treatments (if any)</li>
                         </ul>

                         <h4 class="mt-4">Product Certificate</h4>

                         <table class="table table-bordered mt-3">
                             <tr>
                                 <th>Certificate ID</th>
                                 <td><strong>ABC | Gem | 101</strong></td>
                             </tr>
                             <tr>
                                 <th>Weight</th>
                                 <td>5.25 Carat</td>
                             </tr>
                             <tr>
                                 <th>Shape / Cut</th>
                                 <td>Oval Mixed Cut</td>
                             </tr>
                             <tr>
                                 <th>Color</th>
                                 <td>Royal Blue</td>
                             </tr>
                             <tr>
                                 <th>Optic Character</th>
                                 <td>Uniaxial (-)</td>
                             </tr>
                             <tr>
                                 <th>Refractive Index</th>
                                 <td>1.762 – 1.770</td>
                             </tr>
                             <tr>
                                 <th>Specific Gravity</th>
                                 <td>3.98 – 4.05</td>
                             </tr>
                             <tr>
                                 <th>Species Group</th>
                                 <td>Corundum</td>
                             </tr>
                             <tr>
                                 <th>Remarks</th>
                                 <td>Natural gemstone, no indications of treatment</td>
                             </tr>
                         </table>

                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
