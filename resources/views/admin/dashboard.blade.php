@extends('admin.template.admin_master')

{{-- @section('page-title', 'Dashboard') --}}

@section('content')





        <div class="page-content">

            <div class="container-fluid">
                
                <div class="row justify-content-center">                                 
                    <div class="col-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">                      
                                        <h4 class="card-title">Projects</h4>                      
                                    </div><!--end col-->
                                    <div class="col-auto"> 
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="icofont-calendar fs-5 me-1"></i> This Year<i class="las la-angle-down ms-1"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="#">Today</a>
                                                <a class="dropdown-item" href="#">Last Week</a>
                                                <a class="dropdown-item" href="#">Last Month</a>
                                                <a class="dropdown-item" href="#">This Year</a>
                                            </div>
                                        </div>               
                                    </div><!--end col-->
                                </div>  <!--end row-->                                  
                            </div><!--end card-header-->
                            <div class="card-body pt-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Project Name</th>
                                                <th>Client Name</th>
                                                <th>Start Date</th>
                                                <th>Deadline</th>
                                                <th>Status</th>
                                                <th>Progress</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Product Devlopment</td>
                                                <td>
                                                    <img src="assets/images/users/avatar-2.jpg" alt="" class="thumb-sm rounded me-2 d-inline-block">
                                                    Kevin J. Heal
                                                </td>
                                                <td>20/3/2025</td>
                                                <td>5/5/2025</td>
                                                <td><span class="badge text-success border border-success px-2">Active</span></td>
                                                <td>
                                                    <small class="float-end ms-2 pt-1 fs-10">92%</small>
                                                    <div class="progress mt-2" style="height:2px;">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: 92%;" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>New Office Building</td>
                                                <td>
                                                    <img src="assets/images/users/avatar-3.jpg" alt="" class="thumb-sm rounded me-2 d-inline-block">
                                                    Frank M. Lyons
                                                </td>
                                                <td>11/6/2025</td>
                                                <td>15/7/2025</td>
                                                <td><span class="badge  text-warning border border-warning px-2">Panding</span></td>
                                                <td>
                                                    <small class="float-end ms-2 pt-1 fs-10">0%</small>
                                                    <div class="progress mt-2" style="height:2px;">
                                                        <div class="progress-bar  bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Website &amp; Blog</td>
                                                <td>
                                                    <img src="assets/images/users/avatar-4.jpg" alt="" class="thumb-sm rounded me-2 d-inline-block">
                                                    Hyman M. Cross
                                                </td>
                                                <td>21/6/2025</td>
                                                <td>3/7/2025</td>
                                                <td><span class="badge  text-warning border border-warning px-2">Panding</span></td>
                                                <td>
                                                    <small class="float-end ms-2 pt-1 fs-10">0%</small>
                                                    <div class="progress mt-2" style="height:2px;">
                                                        <div class="progress-bar  bg-success" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Market Research</td>
                                                <td>
                                                    <img src="assets/images/users/avatar-5.jpg" alt="" class="thumb-sm rounded me-2 d-inline-block">
                                                    Angelo E. Butler
                                                </td>
                                                <td>30/4/2025</td>
                                                <td>1/6/2025</td>
                                                <td><span class="badge text-success border border-success px-2">Active</span></td>
                                                <td>
                                                    <small class="float-end ms-2 pt-1 fs-10">78%</small>
                                                    <div class="progress mt-2" style="height:2px;">
                                                        <div class="progress-bar  bg-success" role="progressbar" style="width: 78%;" aria-valuenow="78" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class=" bg-ptn-2-img bg-soft-danger">
                                                <td>Export Marketing</td>
                                                <td>
                                                    <img src="assets/images/users/avatar-6.jpg" alt="" class="thumb-sm rounded me-2 d-inline-block">
                                                    Robert C. Golding
                                                </td>
                                                <td>20/3/2025</td>
                                                <td>5/5/2025</td>
                                                <td><span class="badge text-success border border-success px-2">Active</span></td>
                                                <td>
                                                    <small class="float-end ms-2 pt-1 fs-10">45%</small>
                                                    <div class="progress mt-2" style="height:2px;">
                                                        <div class="progress-bar  bg-success" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td>Website &amp; Blog</td>
                                                <td>
                                                    <img src="assets/images/users/avatar-8.jpg" alt="" class="thumb-sm rounded me-2 d-inline-block">
                                                    Phillip T. Morse
                                                </td>
                                                <td>8/4/2025</td>
                                                <td>2/6/2025</td>
                                                <td><span class="badge bg-danger text-white border border-danger px-2">Complete</span></td>
                                                <td>
                                                    <small class="float-end ms-2 pt-1 fs-10">100%</small>
                                                    <div class="progress mt-2" style="height:2px;">
                                                        <div class="progress-bar  bg-danger" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </td>
                                            </tr>                                                                                                  
                                        </tbody>
                                    </table>                                                                                   
                                </div><!--end table-responsive-->                                
                            </div><!--end card-body--> 
                        </div><!--end card--> 
                    </div> <!--end col-->  

                </div><!--end row-->
                
            </div>
            
        </div>
        <!-- end page content -->


@endsection
