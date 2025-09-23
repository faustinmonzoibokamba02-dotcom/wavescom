@extends('layouts.frontend-service')
    @section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        {{-- HEAD SERVICE start --}}

         <div class="head-service">
            <div class="head-service-under">
                <h2>Campagne SMS </h2>
                <h4 class="">
                    Envoi des sms en national et sur plusieurs autres destinations en international
                </h4>
            </div>
        </div>
        {{-- End HEAD SERVICE  --}}


        <!-- Service Start -->
        <div class="container-fluid py-5 wow " >
            <div class="container ">
                <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" >
                    <h2 class="fw-bold  text-title">NOS SERVICES</h2>
                    <h4 class="mb-0">Connecté à plusieurs opérateurs en RDC et dans le monde,
                         <span style="color: #613EC0;">Wavescom</span> propose les services SMS suivants </h4>
                </div>
                <div class="row-service row g-5">
                    <div class="service-sms col-lg-4 col-md-6 wow zoomIn" >
                        <div class="sms service-item bg-light  d-flex flex-column align-items-center justify-content-center text-center">
                            <img src="{{asset('img/sms-bulk-service.jpg')}}" alt="">
                            <h4 class="mb-3">Bulk SMS</h4>
                            <p class="m-0">
                                Envoyez des SMS personnalisés à un large public pour promouvoir vos produits et services.
                             </p>
                            <a class="btn btn-lg btn-primary rounded" href="{{ route('solutions.index') }}">
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="service-sms col-lg-4 col-md-6 wow zoomIn" >
                        <div class="sms service-item bg-light  d-flex flex-column align-items-center justify-content-center text-center">
                            <img src="{{asset('img/sms-alert-service.jpg')}}" alt="">
                            <h4 class="mb-3">SMS Alert </h4>
                            <p class="m-0">
                                Alertez vos clients en temps réel de l'état de leurs comptes, commandes, ou de tout autre événement important.
                            </p>
                            <a class="btn btn-lg btn-primary rounded" href="">
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                   
                    <div class="service-sms col-lg-4 col-md-6 wow zoomIn" >
                        <div class="sms service-item bg-light  d-flex flex-column align-items-center justify-content-center text-center">
                            <img src="{{asset('img/sms-whatsapp-service.jpg')}}" alt="">
                            <h4 class="mb-3">Bulk WhatsApp:</h4>
                            <p class="m-0">
                                Diffusez des messages et du contenu multimédia à plus de 10 000 prospects et/ou clients via WhatsApp pour
                                 une communication plus interactive et personnalisée juste en un clic
                            </p>
                            <a class="btn btn-lg btn-primary rounded" href="">
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
              
                </div>
            </div>
        </div>
        <!-- Service End -->
        
        {{-- Fonctionnement start --}}
        <div class="container container-fonctionnement">
            <h1 class="text-title text-uppercase">wavescom SMS A2P & API</h1>
            <p class="text-fx" style="">
                Informez dès à présent vos clients ou prospects par SMS à partir de notre plateforme web ou de l'API SMS. 
            </p>
            {{-- row plateforme start--}}
            <div class="row mt-3">
                <div class="row-fx col-lg-6">             
                    <h4>Envoi de SMS depuis notre Plateforme Web</h4>
                    <p>Profitez de notre plateforme web pour envoyer facilement vos SMS de notification,
                        d'authentification et de marketing en quelques clics seulement. Aucune expertise technique n'est requise, 
                        notre plateforme web conviviale et complète vous accompagne. Bénéficiez de fonctionnalités avancées pour composer,
                        envoyer et planifier vos SMS. Envoyez vos messages texte individuellement ou à une liste de contacts directement,
                        ou importez-les depuis un fichier Excel ou CSV.
                         <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >En Savoir plus</a>
                    </p>
                   
                </div>
                <div class="col-lg-6">
                    <img src="{{asset('img/sms-atop.jpg')}}" style="max-width:100%">
                </div>
            </div>
            {{-- End plateforme start --}}

            {{-- API start --}}
            <div class="row flex-column-reverse flex-md-row mt-5">
                <div class="col-lg-6">
                    <img src="{{asset('img/api_programmer_sms.jpg')}}" style="max-width:100%">
                </div>
                <div class="row-fx col-lg-6">
                    <h4>Envoi de messages texte via l'API destinée aux développeurs</h4>
                    <p>
                        Développez vos propres applications et logiciels pour envoyer des SMS connectés à vos bases de données
                        en utilisant notre API SMS destinée aux développeurs.
                    </p>
                    <p> Déclenchez l'envoi de vos SMS en fonction des interactions de 
                        vos utilisateurs sur votre application. Planifiez facilement vos campagnes SMS selon vos exigences,
                        rédigez des messages longs (de plus de 160 caractères) et personnalisez l'expéditeur.
                        <a href="{{route('developpeurs.api')}}" class="btn bg-color text-white px-1 wow " >En Savoir plus</a>
                    </p> 
                </div>
            </div>
            {{-- End API start --}}
        </div>
        {{-- End Fonctionnement start --}}
        
        <!-- subject Start -->
        <div class="container-fluid py-5 wow fadeInUp" >
            <div class="container py-5">
        
                <div class="row g-0">
                    <div class="col-lg-4 wow slideInUp" >
                        <div class="bg-light rounded">
                            <div class="border-bottom py-2 px-5 mb-1">
                                <h4 class="text-title mb-1">Plateforme tres conviviale</h4>
                            </div>
                            <div class="p-2 pt-0">                      
                                <div class="d-flex justify-content-between mb-3"><span>Découvrez notre plateforme conviviale et intuitive 
                                    conçue pour simplifier vos communications !</span>
                                </div>                                                   
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 wow slideInUp" >
                        <div class="bg-white rounded shadow position-relative" style="z-index: 1;">
                            <div class="border-bottom py-2 px-5 mb-1">
                                <h4 class="text-title mb-1">Detecteur de doublons</h4>
                            </div>
                            <div class="p-2 pt-0">                       
                                <div class="d-flex justify-content-between mb-3">
                                    <span>
                                    Avec notre détecteur de doublons intégré, vous pouvez éviter d'envoyé deux fois le meme message à un client et optimiser
                                    l'efficacité de vos envois.
                                    </span>
                                </div>                       
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 wow slideInUp" >
                        <div class="bg-light rounded">
                            <div class="border-bottom py-2 px-5 mb-1">
                                <h4 class="text-title mb-1">Télécharger un fichier Excel/CSV</h4>

                            </div>
                            <div class="p-2 pt-0">                      
                                <div class="d-flex justify-content-between mb-3"><span> 
                                    Téléchargez facilement vos listes de contacts au format Excel/CSV pour une gestion simplifiée
                                    </span>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 wow slideInUp" >
                        <div class="bg-white rounded shadow position-relative" style="z-index: 1;">
                            <div class="border-bottom py-2 px-5 mb-1">
                                <h4 class="text-title mb-1">Choix sur Sender</h4>
                            </div>
                            <div class="p-2 pt-0">                       
                                <div class="d-flex justify-content-between mb-3">
                                    <span>
                                    Une personnalisation avancée de vos messages ! Avec la possibilité de choisir entre un sender dynamique ou Fixe
                                    </span>
                                </div>                       
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 wow slideInUp" >
                        <div class="bg-light rounded">
                            <div class="border-bottom py-2 px-5 mb-1">
                                <h4 class="text-title mb-1">Detecteur des caracteurs unicodes</h4>
                            </div>
                            <div class="p-2 pt-0">                      
                                <div class="d-flex justify-content-between mb-3"><span>
                                    Notre détecteur des caractères Unicode vous assure une transmission fluide et 
                                    sans erreur de vos messages multilingues.</span>
                                </div>
                                    
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 wow slideInUp" >
                        <div class="bg-white rounded shadow position-relative" style="z-index: 1;">
                            <div class="border-bottom py-2 px-5 mb-1">
                                <h4 class="text-title mb-1">SMS Flash</h4>
                            </div>
                            <div class="p-2 pt-0">                       
                                <div class="d-flex justify-content-between mb-3"><span>
                                    De plus, profitez de la fonctionnalité SMS Flash pour des communications urgentes et percutantes.
                                </div>                       
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- subject End -->
        {{-- AVANTAGES FLASH start --}}
        <div class="container-flash">
           
            <div class="advantages-flash">
                <h2>Avantages des SMS Flash </h2>
                <p><i class="bi bi-check-circle-fill"></i> Garantie de lecture : Le message est affiché automatiquement sur l'écran du destinataire, ce qui garantit qu'il le lira.</p>
                <p><i class="bi bi-lightning-fill"></i> Impact immédiat : Le message attire immédiatement l'attention du destinataire.</p>
                <p><i class="bi bi-exclamation-triangle-fill"></i> Urgence : Le SMS Flash est souvent utilisé pour diffuser des messages urgents ou importants.</p>
            </div>
        </div>
        {{-- AVANTAGES FLASH END --}}

        <!-- Testimonial Start -->
        {{-- <div class="container-fluid  wow fadeInUp" >
            <div class="container py-2">
                <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" >
                    <h2 class="fw-bold text-title text-uppercase">Comment Fonctionne Wavescom ?</h2>
                    <h4 class="mb-0">Nous mettons en relation les opérateurs, les agrégateurs, 
                        les distributeurs et les entreprises qui échangent des SMS en nationale (RD Congo) et à l'échelle mondiale.</h4>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" >
                    <div class="testimonial-item bg-light my-4">
                        <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                          
                            <div class="ps-4">
                                <h4 class="text-primary mb-1">Demande d'inscription</h4>
                                
                            </div>
                        </div>
                        <div class="pt-4 pb-5 px-5">
                            Contactez-nous pour demander votre adhésion à wavescom. Notre entreprise vous sollicitera les 
                            renseignements requis afin que vous puissiez démarrer les operations en envoyant
                             des sms a partir de notre plateforme web et API.
                        </div>
                    </div>
                    <div class="testimonial-item bg-light my-4">
                        <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                            
                            <div class="ps-4">
                                <h4 class="text-primary mb-1">Itinéraires directs</h4>
                             
                            </div>
                        </div>
                        <div class="pt-4 pb-5 px-5">
                            Envoyez des messages  en ligne En RD Congo ou vers n'importe quel autre pays dans le monde. Assurez-vous une livraison
                             garantie grâce à nos réseaux de Niveau 1.
                        </div>
                    </div>
                    <div class="testimonial-item bg-light my-4">
                        <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                           
                            <div class="ps-4">
                                <h4 class="text-primary mb-1"> Commerciale</h4>
                              
                            </div>
                        </div>
                        <div class="pt-4 pb-5 px-5">
                            Une fois que votre itinéraire est opérationnel,
                             consultez les statistiques des SMS envoyés à partir de notre plateforme pour optimiser votre activité commerciale.
                        </div>
                    </div>
                    
                </div>
            </div>
        </div> --}}
        <!-- Testimonial End -->

        {{-- @include('services.test'); --}}

    @endsection