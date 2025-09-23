<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Wavescom | a propos</title>

        <link rel="icon" type="image/png" href="{{ asset('LOGO-01.jpg') }}">

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */
            html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-t{border-top-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.dark\:text-gray-500{--tw-text-opacity:1;color:#6b7280;color:rgba(107,114,128,var(--tw-text-opacity))}}
        </style>
        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">


        <!-- Libraries Stylesheet -->
        <link href="{{asset('lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
        <link href="{{asset('lib/animate/animate.min.css')}}" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{asset('css/style.css')}}" rel="stylesheet">

        <!-- wavescom Stylesheet -->
        <link href="{{asset('css/header.css')}}" rel="stylesheet">
        <link href="{{asset('css/welcome.css')}}" rel="stylesheet">
        <link href="{{asset('css/about.css')}}" rel="stylesheet">
        <link href="{{asset('css/footer.css')}}" rel="stylesheet">
        <link href="{{asset('css/services/index.css')}}" rel="stylesheet">
        <style>
            body {
                font-family: 'Nunito', sans-serif;
            }
        </style>
    </head>
    
    <body class="" id="body">
        @include('layouts.inc.header-apropos')
        
        <main class="main-container" style="/*margin-top: 98px!important;*/" >

        {{-- HEAD SERVICE start --}}

        <div class="head-service mb-5">
            <div class="head-service-under">
                <h2>A PROPOS </h2>
                {{-- <h4 class="">
                    Envoi des sms en national et sur plusieurs autres destinations en international
                </h4> --}}
            </div>
        </div>
        {{-- End HEAD SERVICE  --}}
            
    @include('layouts.inc.about')
            
            <!-- About 2 Start -->
        <div class="about-container container-fluid py-5 wow fadeInUp" >
            <div class="container py-2">
                <div class="row g-5">
                    <div class="row-about col-lg-7">
                        <div class="text-title section-title position-relative pb-3 mb-2">
                            {{-- <h5 class="fw-bold text-title text-uppercase">QUI SOMMES-NOUS ?</h5> --}}
                            <h4 class="mb-0">Une équipe passionnée à votre service</h4>
                        </div>
                        <p class="text-about">
                            Plongez au cœur de notre entreprise et laissez-vous inspirer par notre passion pour l'innovation et 
                            la qualité. Wavescom, une équipe dévouée à votre réussite.
    
                        </p>
                        <p class="text-about mb-2">
                            Rejoignez-nous dans cette mission des solutions de communication pour votre entreprise en défis et en opportunités. Ensemble, 
                            construisons un avenir de communication sure à la hauteur de vos ambitions, en communiquant par SMS en RDC et en International avec vos clients.
                            {{-- <a href="{{route('contacts.index')}}" class="btn bg-color text-white py-1 px-1 mt-3 wow " >Contactez-nous</a> --}}
                        </p>
                        
    
                    </div>
                    <div class="container-img col-lg-5" style="min-height: 250px;">
                        <div class="container-img-under position-relative h-100">
                            {{-- <img class="position-absolute w-100 h-100  wow " src="{{asset('img/visuel02.jpg')}}" style="object-fit: cover;"> --}}
                            <iframe class="position-absolute w-100 h-100 wow" src="https://www.youtube.com/embed/BnrweO1M__c" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="object-fit: cover;"></iframe>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- About 2 End -->

    <!-- subject Start -->
    <div class="container-fluid py-3 wow " >
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-title text-uppercase">Nos fondamentaux</h5>
                {{-- <h3 class="mb-0">Nous sommes là pour vous aidez à atteindre rapidement vos clients</h3> --}}
            </div>
           
            <div class="container-subject row g-0">
                <div class="col-lg-4 wow slideInUp" >
                    <div class=" rounded" style="background: #F4F4F4;">
                        <div class="border-bottom py-2 px-5 mb-1">
                            <h4 class="text-title mb-1">NOTRE MISSION</h4>
                            {{-- <small class="text-uppercase">For Small Size Business</small> --}}
                        </div>
                        <div class="p-5 pt-0">
                            
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span> Rendre disponible
                                l’information avec ou sans
                                internet,</span></div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span>Faciliter la
                                communication entre une
                                structure et ses clients.</span></div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span> Satisfaire nos clients par
                                la qualité de nos services</span></div>
                                                        
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" >
                    <div class="bg-white rounded shadow position-relative" style="z-index: 1;">
                        <div class="border-bottom py-2 px-5 mb-1">
                            <h4 class="text-title mb-1">NOTRE VISION</h4>
                            {{-- <small class="text-uppercase">For Medium Size Business</small> --}}
                        </div>
                        <div class="p-5 pt-0">
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span><strong>Simplicité </strong> :
                                Offrir une plateforme de SMS facile à utiliser et accessible à tous, quel que soit le niveau de technicité.
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span> <strong>Efficacité</strong> :                               
                                Garantir la livraison rapide et fiable des SMS, avec un taux de réussite élevé.</span>
                                
                            </div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i><span> <strong>Innovation</strong> :
                                Développer continuellement de nouvelles fonctionnalités et services SMS pour répondre aux besoins évolutifs des clients.
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i><span> <strong>Confiance</strong> :
                                Bâtir une relation de confiance avec les clients en leur offrant un service de qualité et une assistance réactive.</span>
                                
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" >
                    <div class=" rounded" style="background: #F4F4F4">
                        <div class="border-bottom py-2 px-5 mb-1">
                            <h4 class="text-title mb-1">NOS VALEURS</h4>
                            {{-- <small class="text-uppercase">For Large Size Business</small> --}}
                        </div>
                        <div class="p-5 pt-0">
                           
                            <div class="d-flex justify-content-between mb-3"></span><i class="fa fa-check text-primary pt-1"></i> <span> <strong>Rapidité </strong> :
                                rapidité dans l’exécution du travail
                                
                            </div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span> <strong>Intégrité</strong> :                               
                                engagement à garder  confidentielles  les informations des clients
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span> <strong>Responsabilité</strong> :
                                utilisation des SMS de manière responsable et éthique, en respectant la vie privée des utilisateurs.
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-3"><i class="fa fa-check text-primary pt-1"></i> <span> <strong>Qualité de service</strong> :
                                un service de qualité offert
                                </span>
                            </div>

                            {{-- <a href="" class="btn btn-primary py-2 px-4 mt-4">Order Now</a> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- subject End -->

    
   
<!-- Testimonial Start -->
    <div class="container-fluid  wow fadeInUp" >
        <div class="container py-2">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" >
                <h2 class="fw-bold text-title text-uppercase">Comment Fonctionne Wavescom ?</h2>
                <h4 class="mb-0">
                    Nous connectons les opérateurs télécoms, les agrégateurs, les distributeurs et les entreprises qui échangent
                     des SMS en nationale et en international
                </h4>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" >

                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Liaison directe </h4>
                            
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5" style="text-align:justify">
                        Grâce à nos connections premium, wavescom vous assure une qualité de service et une livraison garantie. 
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-3">
                        
                        <div class="ps-4">
                            <h5 class="text-primary mb-1">Confidentialité d’information </h5>
                            
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5 " style="text-align:justify">
                        Nous respectons et gardons confidentielle certains agrégateurs et distributeurs qui ne souhaitent pas être mis en avant.
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        
                        <div class="ps-4">
                            <h4 class="text-primary mb-1"> Commerciale</h4>
                            
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5" style="text-align:justify">
                        Une fois que votre besoin est cerné, un devis est établi pour un prépaiement avant de passer à la partie 
                        technique, celle des envois de sms. 
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Testimonial End -->
            <!-- subject Start -->
            <div class="container-fluid py-5 wow fadeInUp" >
                <div class="container py-5">
                    <div class="text-title section-title position-relative pb-3 mb-2">
                        {{-- <h5 class="fw-bold text-title text-uppercase">QUI SOMMES-NOUS ?</h5> --}}
                        <h4 class="mb-0" style="color:#2a8a07;">Les actualités sur Wavescom</h4>
                    </div>
                    <div class="row g-0">
                        <div class="col-lg-4 wow slideInUp" >
                            <div class="bg-light rounded">
                                <div class="border-bottom py-2 px-5 mb-1">
                                    <h6 class="text-title mb-1">Solutions de Télécommunications</h6>
                                </div>
                                <div class="p-2 pt-0">  
                                    <div class=" rounded  d-flex wow zoomIn" >
                                        <img class="position-relative rounded w-100 " style="height: 200px;" src="{{asset('img/flyers-waves-sms.jpg')}}" alt="">
                                     </div>                    
                                    <div class="d-flex justify-content-between mb-3">
                                        <span>Wavescom : Votre Partenaire pour des Solutions de Communication par SMS 
                                            et des Produits de Qualité
                                        </span>
                                    </div>                                                   
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 wow slideInUp" >
                            <div class="bg-white rounded shadow position-relative" style="z-index: 1;">
                                <div class="border-bottom py-2 px-5 mb-1">
                                    <h6 class="text-title mb-1"> KUDIA, un maïs de qualité</h6>
                                </div>
                                <div class="p-2 pt-0">
                                    <div class=" rounded  d-flex wow zoomIn" >
                                        <img class="position-relative rounded w-100 " style="height: 200px;" src="{{asset('img/flyers-kudia.jpg')}}" alt="">
                                     </div>                      
                                    <div class="d-flex justify-content-between mb-3">
                                        <span>
                                            KUDIA : Notre maïs est cultivé selon des normes strictes de qualité,
                                             offrant une alimentation nutritive pour les familles et les communautés.
                                        </span>
                                    </div>                       
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 wow slideInUp" >
                            <div class="bg-light rounded">
                                <div class="border-bottom py-2 px-5 mb-1">
                                    <h6 class="text-title mb-1">Eau purifiée YEBO 5L</h6>
    
                                </div>
                                <div class="p-2 pt-0">
                                    <div class=" rounded  d-flex wow zoomIn" >
                                        <img class="position-relative rounded w-100 " style="height: 200px;" src="{{asset('img/flyers-yebo.jpg')}}" alt="">
                                     </div>                      
                                    <div class="d-flex justify-content-between mb-3"><span> 
                                        YEBO : Notre eau purifiée en format 5L est idéale pour les ménages,
                                         garantissant une hydratation propre et sécurisée.
                                        </span>
                                    </div>
    
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- subject End -->

    {{-- 1111 --}}
        <div class="inscrire">
            <div class="container">
            <h2 style="color:#48CF15; text-align:center;">Inscrivez-vous et une démo vous sera offerte gratuitement.</h2>
                <div style="text-align:center; color:#613EC0">Nous vous offrions un compte gratuitement et essayez nos services à partir 
                    de notre interface web ou API
                    {{-- <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow  animated" style="visibility: visible;">Contactez-nous</a> --}}
                </div>
            </div>
        </div>
    {{-- 11111 --}}


        </main>

        {{-- @include('layouts.inc.vendor') --}}
        @include('layouts.inc.footer')

<!--Template main JS file-->
<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('lib/wow/wow.min.js')}}"></script>
<script src="{{asset('lib/easing/easing.min.js')}}"></script>
<script src="{{asset('lib/waypoints/waypoints.min.js')}}"></script>
<script src="{{asset('lib/counterup/counterup.min.js')}}"></script>
<script src="{{asset('lib/owlcarousel/owl.carousel.min.js')}}"></script>

<!-- Template Javascript -->
<script src="{{asset('js/main.js')}}"></script>
    </body>
</html>
