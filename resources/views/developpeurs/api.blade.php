@extends('layouts.frontend-developpeur')
    @section('content')
        {{-- HEAD API start --}}

        <div class="head-api">
            <div class="head-api-under">
                <h2>Intégration simplifiée  avec l'API de wavescom</h2>
                <h4>
                    Explorez notre documentation API complète pour une intégration fluide et efficace de Wavescom dans vos applications.
                </h4>
            </div>
        </div>
        {{-- End HEAD SERVICE  --}}


        <!-- Page API Start -->
        <div class="container-fluid py-5 wow fadeInUp" >
            <div class="container container-sms-bulk py-5">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-1">
                            <h5 class="fw-bold text-title">API SMS</h5>
                            <h6 class="mb-0">Découvrez le potentiel des API SMS pour optimiser votre communication et renforcer l'engagement de vos clients 
                                avec l'envoi de SMS depuis vos services de manière simple et efficace.
                            </h6>
                        </div>
                       
                        <p class="text-sms-bulk mb-0"><i class="bi bi-check-circle-fill"></i>
                            Une API SMS offre la possibilité de créer un SMS gateway (passerelle SMS) pour envoyer des SMS directement
                             à partir d'un logiciel, quel que soit le langage de programmation utilisé. 
                        </p>
                        <p class="text-sms-bulk mb-0"> <i class="fa fa-check text-primary "></i> Intégrer les requêtes d'envoi de SMS 
                             au sein de vos algorithmes permet d'automatiser l'envoi, la réception et le contrôle des messages SMS depuis
                              votre logiciel dédié ou plateforme.

                        </p>
                        <p class="text-sms-bulk mb-0"><i class="bi bi-check-circle-fill"></i> Intégrez facilement l'envoi de SMS dans vos applications grâce à notre API SMS. Accessible à tous les développeurs,
                             elle est entièrement documentée Méthode  par Méthode  dans la documentation technique que nous mettons à votre disposition.
                             <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Contactez-nous</a>
                        </p>
                        
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/api-concept.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quote End -->


        <!-- Developpeur API SMS Start -->
        <div class="container-fluid  wow fadeInUp" >
            <div class="container container-sms-bulk ">
                <div class="row g-5">
                    <div class="developpeur-api-sms">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title">Les principaux points concernant l'API SMS :</h5>
                            <h6 class="mb-0 w-100">
                                l'API SMS offre une solution flexible, puissante et bien documentée pour intégrer la fonctionnalité 
                                d'envoi et de réception de SMS dans les applications.
                            </h6>
                        </div>
                       
                        {{-- Compaign Business start --}}
                        <div class=" row flex-column-reverse flex-md-row ">
                            
                            {{-- UNDER ITEM --}}
                            <div class="feature row section-spacing-sm pt-0 mt-2">
                              
                            </div>
                            {{-- UNDER ITEM --}}
                        </div>
                        {{-- End Compaign Business start --}}

                        <div class="api-sms mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-sitting.jpg')}}" alt=""> --}}
                                <i class="bi bi-book"></i>
                            </div>
                            <h6>Documentation fournie  </h6>
                            <p class="text-sms-compaign">
                                La documentation fournie est exhaustive, gratuite et facilite  l'intégration de nos API SMS.
                            </p>
                          
                        </div>
                        
                        <div class="api-sms mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-cible.jpg')}}" alt=""> --}}
                                <i class="bi bi-shield-lock"></i> 
                            </div>

                            <h6>Une sécurité maximale </h6>
                            <p class="text-sms-compaign">
                                Nos API SMS chiffrent les données lors de l'envoi et de la réception de messages
                            </p>
                        </div>
                        <div class="api-sms mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-cible.jpg')}}" alt=""> --}}
                                <i class="bi bi-server"></i>
                            </div>

                            <h6>Une liaison stable </h6>
                            <p class="text-sms-compaign">
                                Notre infrastructure fiable garantit une connectivité constante et Sécurité pour vos trafic sms. 
                            </p>
                        </div>
                        <div class="api-sms mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-direct-sms.jpg')}}" alt=""> --}}
                                <i class="bi bi-headset"></i>
                            </div>

                            <h6>Un support technique </h6>
                            <p class="text-sms-compaign">
                                {{-- support technique de qualité pour intégrer nos API SMS. --}}
                                Notre équipe expérimentée est disponible pour répondre à 
                                vos questions et vous accompagner
                            </p> 
                        </div>
                        
                    </div>
                
                </div>
            </div>
        </div>
        <!-- Developpeur API SMS End -->

           <!-- ATOUT SMS Start -->
           <div class="container-fluid wow " >
            <div class="container container-sms-bulk py-5">
                <div class="row g-5">
                    <div class="developpeur-api-sms ">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-blue ">Tout savoir sur nos API SMS</h5>
                            <h6 class="mb-0">Toutes les demandes de notre API sont détaillées dans notre documentation, 
                                couvrant l'intégration de l'envoi et de la réception de SMS, la gestion des listes de contacts, 
                                ainsi que la génération de rapports de réception, et bien plus encore.</h6>
                        </div> 
                        {{-- PASSERELLE SMS start --}}
                        <div class="container-passerelle ">
                            <div class="section-content">
                                <h2 class="">
                                    Qu'est-ce qu'une API passerelle SMS ?
                                </h2>
                                <p class="text-passerelle">
                                    Une API SMS consiste en un ensemble d'instructions définies qui autorisent les applications à envoyer 
                                    des SMS via une passerelle SMS. Cette API de passerelle SMS est employée pour intégrer une capacité 
                                    d'envoi de SMS en masse de manière native dans les logiciels et applications déjà existants.
                                </p>
                                <p class="text-passerelle">
                                    l'API de passerelle SMS de wavescom vous offre la possibilité d'activer la fonctionnalité d'envoi de SMS au sein de vos plateformes logicielles actuelles.
                                </p>
                                <h3 class="section-subtitle">
                                    API passerelle SMS de wavescom
                                </h3>
                                <p class="text-passerelle">
                                    <a href="{{route('contacts.index')}}" class="">Téléchargez </a> dès maintenant la documentation sur 
                                        notre API de passerelle SMS pour vérifier sa compatibilité avec votre système. Notre API SMS 
                                        peut se fondre dans votre code existant et simplifier la communication avec vos clients.
                                </p>
                                <p class="text-passerelle-special">
                                    Intégrez wavescom dès aujourd'hui et commencez à envoyer des SMS via notre API . Explorez ces ressources pour démarrer.
                                    <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Contactez-nous</a>
                                </p>
                            </div>
                        </div>
                        {{-- End PASSERELLE SMS --}}

                        {{-- ATOUT 2 SMS start --}}
                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/fiabilite-sms-illustration.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Fiabilité </h5>
                            <p class="text-sms">
                                Nos APIs SMS offrent une fiabilité exceptionnelle pour garantir la livraison de vos messages de 
                                manière constante.
                            </p>

                        </div>

                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/api-sms-illustration.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Facilité d'intégration </h5>
                            <p class="text-sms">
                                Nos APIs SMS sont conçues pour une intégration facile et rapide dans votre infrastructure existante.
                            </p>
                          
                        </div>
                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/time-management-illustration-02.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Scalabilité  </h5>
                            <p class="text-sms">
                                Notre solution offre une grande capacité de montée en charge pour répondre à vos besoins croissants en envoi de messages SMS.
                            </p>
                          
                        </div>
                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/global-communication.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Connexion directe </h5>
                            <p class="text-sms">
                                Une connexion directe aux opérateurs pour offrir une livraison plus rapide et efficace des messages SMS, réduisant les risques d'erreurs et de pertes, tout en permettant
                               la qualité de service.
                            </p>
                          
                        </div>

                        {{-- End ATOUT 2 SMS --}}
                    </div>
                  
                </div>
            </div>
        </div>
        <!-- End ATOUT SMS-->



        <div class="alert alert-info-api" style="text-align:center">
            <a href="{{route('contacts.index')}}" style="color:white"> 
            &nbsp; crédits SMS offerts  pour essayer nos services à partir de notre plateforme web ou Nos API SMS </a>
        </div>

         <!-- DEV  API Start -->
         <div class="container-fluid wow fadeInUp" >
            <div class="container container-sms-bulk ">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title">Notre équipe support à votre service</h5>
                            <h6 class="mb-0">Avec Wavescom, vous n'avez plus à compromettre la simplicité au profit de la technicité. 
                                Nous vous offrons à la fois la sécurité et l'expertise technique nécessaires pour tous vos envois de SMS professionnels 
                                à vos clients.
                            </h6>
                        </div>
                       
                        <p class="text-sms-bulk mb-4">
                            Notre équipe support joue un rôle central dans notre activité. Elle donne et conçoit des solutions sophistiquées pour
                             simplifier votre quotidien, veillant à ce que tous SMS professionnels parviennent rapidement à
                              destination. Elle déploie des mesures de sécurité informatique fiable pour la protection de vos données et les informations de vos precieux clients, 
                               avec nos outils d'envoi de SMS.
                             <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Contactez-nous</a>
                        </p>
                        
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/dev-api-illustration.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- DEV  API End -->

    @endsection