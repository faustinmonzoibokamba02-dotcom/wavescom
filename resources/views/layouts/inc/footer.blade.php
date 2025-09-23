
    <!-- Footer Start -->
    <div class="container-fluid bg-container-footer text-light mt-1 wow fadeInUp" >
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-2 col-md-6 footer-about">
                    <div class="footer-icon d-flex flex-column   h-75 bg-footer py-4 px-2">
                        <a href="{{route('contacts.index')}}" class="navbar-brand">
                            <h1 class="m-0"><img src="{{ asset('img/LOGO-02.png') }}"></h1>
                        </a>
                        {{-- <p class="mt-1 mb-2">WAVESCOM est une société de droit congolais créée pour 
                            apporter des solutions technologiques dans le domaine de la communication. 
                        </p> --}}
                        {{-- <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control border-white p-1" placeholder="Your Email">
                                <button class="btn btn-dark">s'inscrire</button>
                            </div>
                        </form> --}}
                    </div>
                </div>
                <div class="col-lg-8 col-md-6">
                    <div class="row gx-5">
                        <div class="col-lg-4 col-md-12 pt-5 mb-5">
                            <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                <h3 class="text-light mb-0">Contact</h3>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-geo-alt text-white me-2"></i>
                                <p class="text-white mb-0">06 av.Adama, Q.Socimat Ngaliema-Kinshasa, RDC</p>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-envelope-open text-white me-2"></i>
                                <p class=" text-white mb-0">contact@wavescom.net</p>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-telephone text-white me-2"></i>
                                <p class="text-white mb-0">+243 890000733</p>
                            </div>
                            <div class="d-flex mt-4">
                                {{-- <a class="btn btn-primary btn-square me-2" href="#"><i class="fab fa-twitter fw-normal"></i></a> --}}
                                <a class="btn btn-square me-2"style="background:#48CF15; color:white;" href="https://www.facebook.com/share/r/guj5ZfxLqTWWSxEg/?mibextid=WC7FNe"><i class="fab fa-facebook-f fw-normal"></i></a>
                                <a class="btn  btn-square me-2"style="background:#48CF15; color:white;" href="https://www.linkedin.com/posts/wavescom-sarlu_sms-marketing-smsmarketing-activity-7231633795500654592-LfcW?utm_source=share&utm_medium=member_desktop"><i class="fab fa-linkedin-in fw-normal"></i></a>
                                <a class="btn btn-square me-2"style="background:#48CF15; color:white;" href="https://youtu.be/BnrweO1M__c?si=RZpvIQrsf5m9zUNS"><i class="fab fa-youtube fw-normal"></i></a>
                                <a class="btn btn-square me-2" style="background:#48CF15; color:white;" href="https://www.tiktok.com/@wavescom_sarlu/video/7400046421254196485?is_from_webapp=1&sender_device=pc"><i class="bi bi-tiktok fw-normal"></i> </a>
                                {{-- <a class="btn btn-primary btn-square" href="#"><i class="fab fa-instagram fw-normal"></i></a> --}}
                            </div>
                        </div>
                        
                        <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                            <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                <h3 class="text-light mb-0">Solutions</h3>
                            </div>
                            <div class="link-animated d-flex flex-column justify-content-start">
                                <a class="text-light mb-2" href="{{ route('solutions.index') }}"><i class="bi bi-arrow-right text-primary me-2"></i>SMS en masse (Bulk SMS)</a>
                                <a class="text-light mb-2" href="{{ route('solutions.plateforme_web') }}"><i class="bi bi-arrow-right text-primary me-2"></i>Plateforme SMS</a>
                                <a class="text-light mb-2" href="{{ route('solutions.revendeurs') }}"><i class="bi bi-arrow-right text-primary me-2"></i>Revendeurs SMS</a>
                                {{-- <a class="text-light mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Meet The Team</a>
                                <a class="text-light mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Latest Blog</a>
                                <a class="text-light" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Contact Us</a> --}}
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                            <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                <h3 class="text-light mb-0">Developpeurs</h3>
                            </div>
                            <div class="link-animated d-flex flex-column justify-content-start">
                                <a class="text-light mb-2" href="{{ route('developpeurs.api') }}"><i class="bi bi-arrow-right text-primary me-2"></i>API SMS</a>
                                <a class="text-light mb-2" href="{{ route('developpeurs.securite') }}"><i class="bi bi-arrow-right text-primary me-2"></i>Securité</a>
                                {{-- <a class="text-light mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Meet The Team</a>
                                <a class="text-light mb-2" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Latest Blog</a>
                                <a class="text-light" href="#"><i class="bi bi-arrow-right text-primary me-2"></i>Contact Us</a> --}}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid text-white" style="background: #061429;">
        <div class="container text-center">
            <div class="row justify-content-end">
                <div class="col-lg-8 col-md-6">
                    <div class="d-flex align-items-center justify-content-center" style="height: 75px;">
                        <p class="text-white  mb-0">&copy; 2024 <strong>waves</strong>com Tous Droits Reservés</p>
						
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#container-header" class="btn btn-lg btn-back-to-top btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>

