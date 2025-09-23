<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <meta name="keywords" content="SMS B2P, SMS Marketing, SMS Notification, SMS Authentification, API SMS, Envoi SMS RDC, Plateforme SMS, Communication Mobile, Marketing Mobile, Bulk SMS RDC, SMS professionnel, Campagne SMS Congo, SMS entreprise, Wavescom, Service SMS DRC, Communication digitale, Messagerie d'entreprise, Marketing direct, SMS par API, SMS en masse RDC">
        <meta name="description" content="Wavescom est votre partenaire de confiance pour les solutions SMS professionnelles en RDC et en Afrique. Nous offrons des services de SMS Marketing, Notification, Authentification et API SMS, pour booster votre communication et atteindre vos clients efficacement.">


        <title>Wavescom | Dashboard</title>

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
        <style>
            body {
                font-family: 'Nunito', sans-serif;
            }
        </style>
    </head>
    
    <body class="" id="body">
        @include('layouts.inc.header')
        
        <main class="main-container" style="/*margin-top: 98px!important;*/" >

            <div class="notice-container">

                <h3 style="color:blank">Communiquez avec tous vos clients en utilisant les <span style="color:#48CF15">SMS</span>, 
                    le moyen de communication mobile le plus rapide et le plus fiable dans le monde
                </h3> 
                <!--Notice-->
                <div class="notice">
                    <div class="notice-first">
                        <p>
                            SMS Pro
                        </p>
                    </div>
                    <div class="notice-first">
                        <p>
                            SMS dévivrés en national et en international
                        </p>
                    </div>
                    <div class="notice-first">
                        <p>
                            Une Clientèle (Corporate)
                        </p>
                    </div>
                </div>
                <!--End Notice-->
            </div>
            <!--End notice-container-->

            <!--sms-container-->
            <div class="sms-container"> 
                <!--sms-marketing-->
                <div class="type-sms">
                    <div class="sms-icon">
                        {{-- <i class="bi bi-envelope-fill"></i> --}}
                        <img src="{{asset('img/icon-sms-marketing.png')}}" alt="">
                    </div>
                    <div class="sms-content">
                        <h4>SMS Marketing</h4>
                        <p>Un moyen efficace de fidéliser les clients en restant en contact avec eux de manière personnalisée. 
                            En envoyant des offres spéciales, des remises ou des informations pertinentes
                        </p>
                    </div>
                </div>
                <!--End sms-marketing-->

                <!--sms-notification-->
                <div class="type-sms">
                    <div class="sms-icon">
                        {{-- <i class="bi bi-envelope-fill"></i> --}}
                        <img src="{{asset('img/icon-sms-notification.jpg')}}" alt="sms notification">
                    </div>
                    <div class="sms-content">
                        <h4>SMS de Notification</h4>
                        <p> Utilisez les SMS de notification pour envoyer des alertes, des rappels, des confirmations de rendez-vous, 
                            des mises à jour de statut de commande ou d'autres informations importantes aux clients.
                        </p>
                    </div>
                </div>
                <!--End sms-notification-->

                <!--sms-promotionnels-->
                <div class="type-sms">
                    <div class="sms-icon">
                        {{-- <i class="bi bi-envelope-fill"></i> --}}
                        <img src="{{asset('img/icon-sms-authentification.jpg')}}" alt="sms notification">
                    </div>
                    <div class="sms-content">
                        <h4>SMS d'Authentification</h4>
                        <p>
                            Utilisez le SMS pour l'envoi de codes d'authentification ou de liens de vérification pour sécuriser l'accès 
                            aux comptes en ligne, aux applications ou aux services, renforçant ainsi la sécurité des utilisateurs.
                        </p>
                    </div>
                </div>
                <!--End sms-promotionnels-->
            </div>
            <!--End sms-container-->
            
    {{-- @include('layouts.inc.about') --}}
            
    <!-- Features Start -->
    <div class="container-fluid py-2 wow " >
        <div class="container py-2">
            <div class="section-title text-center position-relative pb-3 mb-2 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-title text-uppercase">POURQUOI NOUS CHOISIR ?</h5>
                {{-- <h3 class="mb-0">Nous sommes là pour vous aidez à atteindre rapidement vos clients</h3> --}}
            </div>
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="row g-5">
                        <div class="col-12 wow " >
                            <div class="bg-color rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-envelope text-white"></i>
                            </div>
                            <h4>Destination</h4>
                            <p class="mb-0">Wavescom offre une livraison rapide et fiable des sms, tant au niveau national 
                                qu'international. Restez connecté avec vos clients à travers le monde grâce à notre solution de 
                                messagerie SMS efficace et sécurisée.
                            </p>
                        </div>
                        <div class="col-12 wow " >
                            <div class="bg-color rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-telephone text-white"></i>
                            </div>
                            <h4>Contactez-nous </h4>
                            <p class="mb-0">
                                Adresses, téléphone, email
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4  wow " style="min-height: 350px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-70 rounded wow "  src="{{asset('img/visuel01.jpg')}}" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row g-5">
                        <div class="col-12 wow " >
                            <div class="bg-color rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-laptop text-white"></i>
                            </div>
                            <h4>Plateforme de messagerie</h4>
                            <p class="mb-0">
                                Sur notre plateforme, vous pouvez gérer les clients, les tarifs, 
                                les recharges, la facturation et tous les aspects essentiels de votre entreprise de SMS.
                            </p>
                        </div>
                        <div class="col-12 wow " >
                            <div class="bg-color rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bi bi-headset text-white"></i>
                            </div>
                            <h4>24/7 Support</h4>
                            <p class="mb-0">Un service d'assistance aux utilisateurs de la plateforme  24h/24 et 7jr/7
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features Start -->


    <!-- ADVANTAGES WAVESCOM Start -->
    <div class="container-fluid  wow py-5" >
        <div class="container advantages ">
            <div class="row g-5">
                <div class="advantages-waves">
                    <div class="section-title position-relative pb-0 mb-1">
                        <h1 class="text-title mb-0">Pourquoi travailler avec wavescom ?</h1>
                        <h3 class="mb-0 py-0" style="visibility: hidden;">
                            Faites confiance à Wavescom pour rester connecté et faire passer votre message avec efficacité.
                        </h3>
                    </div>

                    <div class="sms-compaign mb-4">
                        <div class="icon-sms-compaign">
                            {{-- <img src="{{asset('img/people-sitting.jpg')}}" alt=""> --}}
                            <i class="bi bi-award"></i> <!-- Icône d'expertise -->
                        </div>
                        <h6>Expertise </h6>
                        <p class="text-sms-compaign">
                            Notre équipe est composée de professionnels expérimentés dans le domaine de la communication mobile.
                        </p>
                      
                    </div>

                    <div class="sms-compaign mb-4">
                        <div class="icon-sms-compaign">
                            {{-- <img src="{{asset('img/people-sitting.jpg')}}" alt=""> --}}
                            <i class="bi bi-gear"></i> <!-- Icône de technologie -->
                        </div>
                        <h6>Technologie </h6>
                        <p class="text-sms-compaign">
                            Nous utilisons une plateforme de pointe pour garantir la fiabilité et la sécuritéde vos envois.
                        </p>
                      
                    </div>

                    <div class="sms-compaign mb-4">
                        <div class="icon-sms-compaign">
                            {{-- <img src="{{asset('img/people-cible.jpg')}}" alt=""> --}}
                            <i class="bi bi-sliders"></i> <!-- Icône de flexibilité -->
                        </div>

                        <h6>Flexilité</h6>
                        <p class="text-sms-compaign">
                            Nous adaptons nos solutions à vos besoins spécifiques et vous offrons un suivi personnalisé.
                        </p>
                    </div>
                    <div class="sms-compaign mb-4">
                        <div class="icon-sms-compaign">
                            {{-- <img src="{{asset('img/people-direct-sms.jpg')}}" alt=""> --}}
                            <i class="bi bi-cash-coin"></i> <!-- Icône de coût -->

                        </div>

                        <h6>Coût </h6>
                        <p class="text-sms-compaign">
                            Nos tarifs sont compétitifs et transparents.
                        </p> 
                    </div>
                    
                </div>
            
            </div>
        </div>
    </div>
    <!-- End ADVANTAGES WAVESCOM -->

    <!-- Developpeurs Start -->
    <div class="developpeurs-container container-fluid py-1 wow " >
        <div class="container py-2">
            <div class="row g-5">
                <div class="under-container">
                    <div class=" position-relative pb-3 mb-2">
                        <h5 class="dev-title fw-bold " style="color: white; font-family: 'Courier New', Courier, monospace;">Notre plateforme de communication omnicanale est conçue pour être 
                            utilisée aussi bien par les développeurs que par les utilisateurs métier/revendeurs.</h5>
                    </div>
                    {{-- Interface Web --}}
                    <div class="dev-web  g-0 mb-3">
                        <h3 class="mb-0 text-light">Interface web Performante </h3>
                        <div class="" style="min-height: 250px;">
                            <div class="position-relative h-100">
                                <img class="position-relative w-100 rounded wow zoomIn"  src="{{asset('img/plateforme.jpg')}}" style="object-fit: cover;">
                            </div>
                        </div>
                        
                        <div class="text-dev-web col-sm-12 wow zoomIn" >
                            <h6 class="mb-3">Une interface web efficace pour envoyer des SMS en toute simplicité.</h6>
                            <h6 class="mb-3">Personnalisez vos messages SMS directement depuis notre interface web</h6>
                            <h6 class="mb-3">Suivez en temps réel la livraison de vos SMS depuis notre interface web. </h6>
                            <h6 class="mb-3">Automatisez l'envoi de SMS à travers notre interface web pour gagner du temps.</h6>
                            <h6 class="mb-3">Protégez vos données et vos communications avec notre interface web sécurisée</h6>
                        </div>
                        
                    </div>
                    {{-- End interface Web --}}
                    {{-- Code API --}}
                    <div class="dev-web  g-0 mb-3">
                        <h3 class="mb-0 text-light">API <strong>waves</strong>com </h3>
                        <div class="" style="min-height: 250px;">
                            <div class="position-relative h-100">
                                <img class="position-relative w-100 rounded wow "  src="{{asset('img/api.jpg')}}" style="object-fit: cover;">
                            </div>
                        </div>
                        <div class="text-dev-web col-sm-12 wow " >
                            <h6 class="mb-3">Intégrez aisément une variété de modules et
                                 canaux de communication dans vos flux 
                                opérationnels en utilisant n'importe quel langage de programmation.
                            </h6>
                        </div>  
                    </div>
                    {{-- End code API --}}

                </div>
                
            </div>
        </div>
    </div>

    <!-- Developpeurs End -->
    
    <!-- Blog Start -->
    <div class="container-fluid py-3 wow fadeInUp">
        <div class="container py-2">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h6 class="fw-bold text-title  text-uppercase">Les actualités sur Wavescom</h6>
                {{-- <h1 class="mb-0">Read The Latest Articles from Our Blog Post</h1> --}}
            </div>
            <div class="row g-5">
                <div class="col-lg-4 wow slideInUp" >
                    <div class="blog-item bg-white rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid w-100" style="height: 200px;" src="{{asset('img/flyers-waves-sms.jpg')}}" alt="">
                            {{-- <a class="position-absolute top-0 start-0 bg-primary text-white rounded-end mt-5 py-2 px-4" href="">BULK SMS</a> --}}
                        </div>
                        <div class="p-4">
                            <div class="d-flex mb-3">
                                <small class="me-3"><i class="far fa-user text-primary me-2"></i>waves</small>
                                <small><i class="far fa-calendar-alt text-primary me-2"></i>25 Jan, 2017</small>
                            </div>
                            <h6 class="mb-3">Solutions de Télécommunications</h6>
                            <p class="text-justify">Wavescom : Votre Partenaire pour des Solutions de Communication par SMS, tant au niveau national qu'international
                                et des Produits de Qualité
                            </p>
                            <a class="text-uppercase" href="{{ route('apropos.article') }}">En savoir plus <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" >
                    <div class="blog-item bg-white rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid w-100" style="height: 200px;" src="{{asset('img/flyers-kudia.jpg')}}" alt="">
                            {{-- <a class="position-absolute top-0 start-0 bg-white text-danger rounded-end mt-5 py-2 px-4" href="#">KUDIA</a> --}}
                        </div>
                        <div class="p-4">
                            <div class="d-flex mb-3">
                                <small class="me-3"><i class="far fa-user text-primary me-2"></i>waves</small>
                                <small><i class="far fa-calendar-alt text-primary me-2"></i>01 avril, 2021</small>
                            </div>
                            <h6 class="mb-3">KUDIA, un maïs de qualité</h6>
                            <p class="text-justify">KUDIA : Notre maïs est cultivé selon des normes strictes de qualité,
                                offrant une alimentation nutritive pour les familles et les communautés.
                            </p>
                            <a class="text-uppercase" href="">En savoir plus <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow slideInUp" >
                    <div class="blog-item bg-white rounded overflow-hidden">
                        <div class="blog-img position-relative overflow-hidden">
                            <img class="img-fluid w-100" style="height: 200px;"  src="{{asset('img/flyers-yebo.jpg')}}" alt="">
                            {{-- <a class="position-absolute top-0 start-0 bg-primary text-white rounded-end mt-5 py-2 px-4" href="#">YEBO</a> --}}
                        </div>
                        <div class="p-4">
                            <div class="d-flex mb-3">
                                <small class="me-3"><i class="far fa-user text-primary me-2"></i>waves</small>
                                <small><i class="far fa-calendar-alt text-primary me-2"></i>01 Juin, 2024</small>
                            </div>
                            <h6 class="mb-3">Eau purifiée YEBO 5L</h6>
                            <p class="text-justify">YEBO : Notre eau purifiée en format 5L est idéale pour les ménages,
                                garantissant une hydratation propre et sécurisée.
                            </p>
                            <a class="text-uppercase" href="">En savoir plus <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog Start -->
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
