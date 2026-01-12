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
                                 <li class="breadcrumb-item active">Contact Us</li>
                             </ul>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="contact-area section-padding pt-50">
         <div class="container">
             <div class="row">
                 <div class="col-lg-6">
                     <div class="contact-info">
                         <h4 class="contact-title">Contact Us</h4>
                         <p>Claritas est etiam processus dynamicus, qui sequitur mutationem consuetudium lectorum. Mirum
                             est notare quam littera gothica, quam nunc putamus parum claram anteposuerit litterarum
                             formas human.</p>
                         <ul>
                             <li><i class="fa fa-fax"></i> Address : No 40 Baria Sreet 133/2 NewYork City</li>
                             <li><i class="fa fa-phone"></i> E-mail: info@yourdomain.com</li>
                             <li><i class="fa fa-envelope-o"></i> +88013245657</li>
                         </ul>
                        
                     </div>
                 </div>
                 <div class="col-lg-6">
                     <div class="contact-message">
                         <h4 class="contact-title">Tell Us Your Project</h4>
                         <form id="contact-form" action="#" method="post"
                             class="contact-form">
                             <div class="row">
                                 <div class="col-lg-12 col-md-6 col-sm-6">
                                     <input name="name" placeholder="Name *" type="text" required="">
                                 </div>
                                 <div class="col-lg-6 col-md-6 col-sm-6">
                                     <input name="phone" placeholder="Phone *" type="text" required="">
                                 </div>
                                 <div class="col-lg-6 col-md-6 col-sm-6">
                                     <input name="email_address" placeholder="Email *" type="text" required="">
                                 </div>
                             
                                 <div class="col-12">
                                     <div class="contact2-textarea text-center">
                                         <textarea placeholder="Message *" name="message" class="form-control2" required=""></textarea>
                                     </div>
                                     <div class="contact-btn">
                                         <button class="btn btn-sqr" type="submit">Send Message</button>
                                     </div>
                                 </div>
                                 <div class="col-12 d-flex justify-content-center">
                                     <p class="form-messege"></p>
                                 </div>
                             </div>
                         </form>
                     </div>
                 </div>

             </div>
         </div>
     </div>

     <div>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d458452.29594552174!2d91.373227846645!3d26.142673493339075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x375a5a287f9133ff%3A0x2bbd1332436bde32!2sGuwahati%2C%20Assam!5e0!3m2!1sen!2sin!4v1768202031130!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
     </div>
 @endsection
