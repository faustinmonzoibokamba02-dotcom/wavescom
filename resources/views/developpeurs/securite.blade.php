@extends('layouts.frontend-developpeur')
    @section('content')
        {{-- HEAD SECURITE start --}}

        <div class="head-securite">
            <div class="head-securite-under">
                <h2>Protégez vos Données et vos clients avec Wavescom</h2>
                <h4>
                    Avec des mesures de sécurité avancées et des protocoles de protection des données, 
                    vous pouvez avoir l'esprit tranquille en utilisant notre plateforme pour vos besoins de communication par SMS.
                </h4>
            </div>
        </div>
        {{-- End HEAD SERVICE  --}}


        <!-- DEVELOPPEURS SECURITE Start -->
        <div class="container-fluid wow " >
            <div class="container container-sms-bulk container-securite py-5">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title text-uppercase">Sécurité  </h5>
                            
                        </div>
                        <h6 class="text-securite mb-0">
                            La sécurité n'est pas un choix, c'est une responsabilité absolue
                        </h6>
                        <p class="text-sms-bulk mb-4">
                            Protégez vos clients et vos données grâce à l’authentification sécurisée de notre plateforme web et API pour envoyer les sms à vos clients ou cibles.
                            <br>
                             <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Contactez-nous</a>
                        </p>
                        
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/data-protection-illustration.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End DEVELOPPEURS SECURITE  -->


        <!-- DEVELOPPEURS SECURITE AVANTAGE Start -->
        <div class="container-fluid wow " >
            <div class="container container-sms-bulk container-securite-special ">
                <div class="row g-5">
                    <span>Des solutions spécifiquement conçues pour garantir la sécurité de vos clients.</span>
                    <div class="developpeur-api-sms ">


                        {{-- ATOUT SECURITE SMS start --}}
                        <div class="atout-securite-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/system-protection-illustration.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Protocoles de sécurité avancés </h5>
                            <p class="text-sms">
                                Notre plateforme et notre API SMS utilisent des protocoles de sécurité avancés tels que le chiffrement
                                 des données, l'authentification à deux facteurs et la surveillance en temps réel pour garantir
                                 la confidentialité et l'intégrité des messages envoyés.
                            </p>

                        </div>

                        <div class="atout-securite-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/system-gdpr-illustration.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Conformité aux normes de sécurité</h5>
                            <p class="text-sms">
                                Nous nous conformons aux normes de sécurité les plus strictes de l'industrie, 
                                telles que le RGPD (Règlement Général sur la Protection des Données), 
                                pour assurer la protection des informations personnelles de vos clients.
                            </p>
                          
                        </div>
                        <div class="atout-securite-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/system-monitoring-illustration.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Surveillance proactive </h5>
                            <p class="text-sms">
                                Notre équipe de sécurité surveille en permanence la plateforme et l'API SMS pour détecter et prévenir 
                                toute activité suspecte, assurant ainsi la fiabilité et la disponibilité continue du service.
                            </p>
                          
                        </div>
                        <div class="atout-securite-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/system-audit-illustration.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Audit de sécurité régulier</h5>
                            <p class="text-sms">
                                Nous réalisons des audits de sécurité réguliers effectués par des experts indépendants pour garantir
                                que nos systèmes et nos pratiques de sécurité sont à jour et offrent une protection optimale contre
                                les menaces émergentes.
                            </p>
                          
                        </div>

                        {{-- End ATOUT SECURITE SMS --}}
                    </div>
                  
                </div>
            </div>
        </div>
        <!-- End DEVELOPPEURS SECURITE AVANTAGE -->

        <!-- SMS MOBILE Start -->
        <div class="container-fluid py-5 wow " >
            <div class="container ">
                <div class="section-title position-relative pb-3 mb-5 mx-auto" >
                    <h2 class="fw-bold  text-title">Les avantages de la sécurité sms mobile</h2>
                    <h4 class="mb-0">Chez Wavescom, votre partenaire de confiance pour des solutions SMS sécurisées et fiables. </h4>
                </div>
                <div class="row-service row g-5">
                    <div class="service-sms col-lg-4 col-md-6 wow " >
                        <div class="sms service-item  d-flex flex-column align-items-center justify-content-center text-center">
                            <img src="{{asset('img/Confidentialite-illustrator.jpg')}}" alt="">
                            <h5 class="mb-3">Confidentialité des échanges</h5>
                            <p class="m-0">
                                Avec WavesCom, vous bénéficiez de SMS sécurisés qui utilisent un chiffrement de pointe pour protéger 
                                le contenu de vos messages. seuls les expéditeurs et les destinataires peuvent voir les messages.
                             </p>
                            
                        </div>
                    </div>
                    <div class="service-sms col-lg-4 col-md-6 wow " >
                        <div class="sms service-item  d-flex flex-column align-items-center justify-content-center text-center">
                            <img src="{{asset('img/authentification-illustrator.jpg')}}" alt="">
                            <h5 class="mb-3">Authentification des expéditeurs </h5>
                            <p class="m-0">
                                Nos technologies de sécurité SMS permettent d'autoriser l'identité des expéditeurs,
                                 offrant une protection supplémentaire contre les tentatives de hameçonnage. 
                            </p>
                            
                        </div>
                    </div>
                    <div class="service-sms col-lg-4 col-md-6 wow " >
                        <div class="sms service-item  d-flex flex-column align-items-center justify-content-center text-center">
                            <img src="{{asset('img/protection-illustrator.jpg')}}" alt="">
                            <h5 class="mb-3">Protection contre les interceptions</h5>
                            <p class="m-0">
                                Grâce au chiffrement de bout en bout de nos SMS, Wavescom assure une protection robuste contre les
                                 interceptions indésirables. 
                            </p>
                            
                        </div>
                    </div>
              
                </div>
            </div>
        </div>
        <!-- SMS MOBILE End -->


        {{-- ALERT SECURITE start --}}
        <div class="alert-securite " style="text-align:center">
            <a href="{{route('contacts.index')}}" style="color:black"> 
                &nbsp; Protégez vos clients grâce à l’authentification sécurisé, c'est de vous Protéger aussi
            </a>
            <div class="alert-under">
                <h3>Sécurité avant tout</h3>
                <p>
                    Découvrez notre engagement envers la protection de vos données. Chez <strong>WAVES</strong>COM, 
                    la sécurité de nos clients est notre priorité absolue. Nous offrons des solutions de pointe dédiées
                     à la protection et à la confidentialité de vos informations. Grâce à des protocoles de sécurité avancés.
                </p>
                <a href="{{route('contacts.index')}}" class="btn btn-primary px-1 wow " >
                    Découvrez comment notre plateforme et notre API SMS sécurisées peuvent répondre à vos besoins en toute confiance.
                </a>
            </div>
        </div>
        {{-- END ALERT SECURITE --}}
    @endsection