@extends('layouts.frontend-solution')
    @section('content')
        {{-- HEAD TRADE start --}}

            <div class="head-trade">
                <div class="head-trade-under">
                    <h2>Devenez revendeur de SMS avec wavescom </h2>
                    <h4>
                        Profitez de notre solution SMS en marque blanche qui vous offre la possibilité d'utiliser l'intégralité de
                        nos services en tant que revendeur et partenaire de <strong>waves</strong>com.
                    </h4>
                </div>
            </div>
        {{-- End HEAD TRADE  --}}

        <!-- Quote Start -->
        <div class="container-fluid py-2 wow fadeInUp" >
            <div class="container container-sms-bulk py-5">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title text-uppercase">Revendeurs SMS </h5>
                            {{-- <h1 class="mb-0">Need A Free Quote? Please Feel Free to Contact Us</h1> --}}
                        </div>
                        <h2>Devenez un distributeur de SMS et créez une nouvelle source de revenus.</h2>
                        
                        <p class="text-sms-bulk mb-4">
                            Découvrez une opportunité passionnante : devenez distributeur de SMS et ouvrez la voie à une nouvelle
                             source de revenus. Rejoignez-nous dès aujourd'hui pour explorer cette perspective prometteuse.
                             <br>
                             <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Contactez-nous</a>
                        </p>
                        <p></p>
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/partnership-illustration.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quote End -->

        {{-- Fonctionnement start --}}
        <div class="container container-fonctionnement">
   
         
            {{-- row plateforme start--}}
            <div class="row mt-3">
                <div class="row-fx col-lg-6">             
                    <h2>Intégrez les solutions SMS à votre offre en devenant partenaire revendeur. </h2>
                    <p class="text-partenaire">
                        Si vous êtes éditeur de logiciels ou une agence de communication souhaitant élargir votre gamme de services,
                        profitez d'un tarif préférentiel à l'achat et revendez les SMS à vos clients à vos propres tarifs.
                        Vous gardez le contrôle sur la gestion de vos clients, leur facturation et leur approvisionnement.
                        <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Tout savoir</a>
                    </p>
                    
                </div>
                <div class="col-lg-6">
                    <img src="{{asset('img/international-trade-illustration.jpg')}}" style="max-width:100%">
                </div>
            </div>
            {{-- End plateforme start --}}

            {{-- API start --}}
            
            <div class="row flex-column-reverse flex-md-row mt-5">
                <div class="col-lg-5">
                    <img src="{{asset('img/business-deal-illustration.jpg')}}" style="max-width:100%">
                </div>
                <div class="row-fx col-lg-7">
                    <p class="" style="color: blue">Un Partenaire d'Affaires avec wavescom</p>
                    <h2>Collaborez avec <strong>waves</strong>com et devenez un partenaire d'affaires.</h2>
                    <p class="text-partenaire">
                        Vous cherchez une opportunité de diversifier vos revenus et d'offrir des services SMS professionnels à 
                        vos clients ou partenaires ? <a href="{{route('contacts.index')}}">Rejoignez-nous </a> en tant que partenaire d'affaires
                    </p>
                    <p class="text-partenaire">
                        Vous prenez en charge la gestion de vos clients, 
                        et vous recevez un rapport détaillé de toutes les transactions effectuées par vos clients à partir de notre
                        plateforme HTTP et/ou SMPP.
                        <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >En Savoir plus</a>
                    </p> 
                </div>
            </div>
            {{-- End API start --}}
        </div>
        {{-- End Fonctionnement start --}}

        <!-- BUSINESS TRADE Start -->
        <div class="container-fluid  wow fadeInUp py-3" >
            <div class="container business-trade ">
                <div class="row g-5">
                    <div class="business-trade-sms">
                        <div class="section-title position-relative pb-3 mb-2">
                            <p class="fw-bold">Optez pour une solution de SMS professionnels de premier choix</p>
                            <h3 class="mb-0" >
                                Établissez un partenariat avec Wavescom et profitez de ses 10 années d'expérience sur le marché des SMS et des télécommunications.
                            </h3>
                        </div>

                        <div class="sms-compaign mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-sitting.jpg')}}" alt=""> --}}
                                <i class="bi bi-chat-left-dots"></i> 
                            </div>
                            <h6>Envoi de SMS pro </h6>
                            <p class="text-sms-compaign">
                                L'envoi de SMS professionnels peut transformer votre communication de vos clients.
                                 Explorez les avantages et les opportunités offerts par notre systeme d'envoi de SMS professionnel,
                                  conçu pour répondre à vos besoins commerciaux.
                            </p>
                          
                        </div>
                        <div class="sms-compaign mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-cible.jpg')}}" alt=""> --}}
                                <i class="bi bi-layers"></i>
                            </div>

                            <h6>Plateforme web et API SMS</h6>
                            <p class="text-sms-compaign">
                                Simplifiez et automatisez des campagnes de vos clients grâce à notre plateforme web conviviale et notre API SMS flexible.
                                L’anonymat est garanti à 100% 
                            </p>
                        </div>
                        <div class="sms-compaign mb-4">
                            <div class="icon-sms-compaign">
                                {{-- <img src="{{asset('img/people-direct-sms.jpg')}}" alt=""> --}}
                                <i class="bi bi-tools"></i>
                            </div>

                            <h6>Support Technique</h6>
                            <p class="text-sms-compaign">
                                N'hésitez pas à entrer en contact avec notre équipe de conseillers spécialisés, prête à vous accompagner 
                                à chaque étape de votre partenariat avec Wavescom.
                            </p> 
                        </div>
                        
                    </div>
                
                </div>
            </div>
        </div>
        <!-- BUSINESS TRADE End -->

           <!-- sooooo Start -->
           <div class="container-fluid wow fadeInUp" >
            <div class="container container-sms-bulk py-5">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title text-uppercase">Solution SMS en marque blanche</h5>
                            {{-- <h1 class="mb-0">Need A Free Quote? Please Feel Free to Contact Us</h1> --}}
                        </div>
                       
                        <p class="text-sms-bulk mb-4">
                            Une opportunité exceptionnelle pour un revendeur de personnaliser et de commercialiser 
                            des services de messagerie SMS sous votre propre marque, offrant ainsi une expérience client cohérente et professionnelle.
                            
                            <a href="{{route('contacts.index')}}" >
                                Découvrez comment cette solution peut renforcer votre offre de services et fidéliser votre clientèle !
                            </a>
                        </p>
                        
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/self-own-brand-illustration.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quote End -->

        <div class="alert " style="text-align:center">
            <a href="{{route('contacts.index')}}" style="color:black"> 
                {{-- &nbsp;  --}}
                <h2 style="color: blue; display: block; margin-bottom: 20px;">
                    Optez pour une solution de revente de SMS simple conçue pour répondre à vos besoins avec la solution SMS en marque blanche.
                </h2>
                 N'hésitez pas à nous contacter pour bénéficier d'un support complet pour l'intégration
                 ou obtenir plus d'informations sur notre solution.
            </a>
        </div>

    @endsection