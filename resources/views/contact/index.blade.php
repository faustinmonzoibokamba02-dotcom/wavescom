@extends('layouts.frontend-contact')
    @section('content')
        
    @if(session()->has('info'))
        <div class="alert alert-success" role="alert">
            {{ session('info') }}
        </div>
    @endif

        <!-- Contact Start -->
        <div class="container-fluid Container-big-contact wow " >
            <div class="container container-contact py-2" id="container-contact">
                <div class="text-title section-title text-center position-relative pb-3 mb-5 mx-auto" >
                    <h2 class="fw-bold mb-3 text-title text-uppercase">Contact</h2>
                    <h6 class="mb-0">Nous sommes ravis de vous aider ! N'hésitez pas à nous contacter pour toute question,
                         demande d'information ou collaboration. Remplissez le formulaire ci-dessous et nous vous répondrons dans les
                         plus brefs délais. Votre satisfaction est notre priorité ! Merci de votre confiance.</h6>
                </div>
                
                <div class="row g-5">
                    <div class="col-lg-6 wow slideInUp" >
                        <form action="{{ route('contacts.store') }}" method="POST">
                            @csrf

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control px-4" placeholder="Your Name" style="height: 55px;">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control px-4" placeholder="Your Email" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <input type="text" name="subject" class="form-control  px-4" placeholder="Subject" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control  px-4 py-3" rows="4" placeholder="Message"></textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-submit w-100 py-3" type="submit">Envoyer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-6 wow slideInUp bg-success" >
                        <img class="position-relative rounded w-100 h-100" src="{{asset('img/customer-service.jpg')}}" alt="">
                        
                    </div>
                </div>

                <div class=" container-contact-under row g-5 mb-5 py-3">
                    <div class="contact-under-item col-lg-4">
                        <div class="d-flex align-items-center wow " >
                            <div class="item-icon d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="fa fa-phone-alt text-white"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2">Appelez par :</h5>
                                <h6 class="text-primary mb-0">+243 890000733</h6>
                            </div>
                        </div>
                    </div>
                    <div class="contact-under-item col-lg-4">
                        <div class="d-flex align-items-center wow " >
                            <div class="item-icon d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="fa fa-envelope-open text-white"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2">Contactez-nous par e-mail</h5>
                                <h6 class="text-primary mb-0">contact@wavescom.net</h6>
                            </div>
                        </div>
                    </div>
                    <div class="contact-under-item col-lg-4">
                        <div class="d-flex align-items-center wow " >
                            <div class="item-icon d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                                <i class="fa fa-map-marker-alt text-white"></i>
                            </div>
                            <div class="ps-4">
                                <h5 class="mb-2">Visitez notre bureau</h5>
                                <h6 class="text-primary mb-0">06 av.Adama, Q.Socimat Ngaliema-Kinshasa, RDC</h6>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <!-- Contact End -->
    
        

    @endsection