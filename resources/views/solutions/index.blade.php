@extends('layouts.frontend-solution')
    @section('content')
        {{-- HEAD BULK start --}}

        <div class="head-bulk">
            <div class="head-bulk-under">
                <h2>Faire de sms en masse, <strong>waves</strong>com, meilleur partenaire</h2>
                <h4>
                    Simplifiez votre communication par SMS dès aujourd'hui avec Wavescom.
                </h4>
            </div>
        </div>
        {{-- End HEAD BULK SMS  --}}


        <!-- Quote Start -->
        <div class="container-fluid py-5 wow fadeInUp" >
            <div class="container container-sms-bulk py-5">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title text-uppercase">SMS en Masse (Bulk SMS)</h5>
                            {{-- <h1 class="mb-0">Need A Free Quote? Please Feel Free to Contact Us</h1> --}}
                        </div>
                       
                        <p class="text-sms-bulk mb-4">
                            Établissez un contact avec vos clients en RD Congo et à l'échelle mondiale en intégrant les SMS à votre stratégie marketing et à moindre coût.
                            Découvrez la force inégalée du canal SMS pour renforcer l'engagement client et stimuler la croissance de votre entreprise.
                            Profitez de la portée instantanée et de l'impact direct des messages SMS pour promouvoir vos produits.
                            Avec notre solution de SMS marketing,
                            exploitez tout le potentiel des campagnes SMS pour atteindre vos objectifs commerciaux avec succès.
                        </p>
                        
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/marketing-campaign.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quote End -->


        <!-- Compaign SMS Start -->
        <div class="container-fluid  wow fadeInUp" >
            <div class="container container-sms-bulk py-2">
                <div class="row g-5">
                    <div class="avantages-sms-compaign">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title text-uppercase">Avantages des campagnes SMS en masse</h5>
                            <h6 class="mb-0">Optimisez votre stratégie de communication marketing
                                 en déployant des campagnes SMS en masse personnalisées et ciblées. Bénéficiez des atouts majeurs offerts
                                 par le canal SMS pour renforcer l'impact de vos initiatives marketing.
                            </h6>
                        </div>
                       
                        {{-- Compaign Business start --}}
                        <div class="compaign-business row flex-column-reverse flex-md-row ">
                            <div class="col-lg-6">
                                <img src="{{asset('img/wavescom-sms-mt.png')}}" style="max-width:100%">
                            </div>
                            <div class="compaign-business-text row-fx col-lg-6">
                                <h4 class="text-warning">Campagnes SMS pour votre entreprise</h4>
                                <p>
                                    De 96 % des messages SMS sont lus par les utilisateurs en 2 à 10 minutes.
                                     Apprenez à exploiter le potentiel du marketing par SMS pour accroître vos ventes et fidéliser votre clientèle.
                                </p>
                                <p> Optimisez votre communication avec des campagnes SMS pour votre entreprise. 
                                    Atteignez efficacement votre public cible et augmentez l'engagement de vos clients grâce 
                                    à notre guide complet sur le marketing par SMS.
                                    <a href="{{route('contacts.index')}}" class="btn bg-color text-white px-1 wow " >Contactez-nous</a>
                                </p> 
                            </div>
                            {{-- UNDER ITEM --}}
                            <div class="feature row section-spacing-sm pt-0 mt-2">
                                <div class="col-lg-3 col-sm-6">
                                    <img class="header-icon mb-2 mb-sm-3 js-nolazy" src="{{asset('img/abstract-globe03.jpg')}}">
                                    <p class="feature-descr">Envois à l'échelle mondiale et Nationale</p>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <img class="header-icon mb-2 mb-sm-3 js-nolazy" src="{{asset('img/abstract-software02.jpg')}}">
                                    <p class="feature-descr">Plateforme gratuite et Sécurisée</p>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <img class="header-icon mb-2 mb-sm-3 js-nolazy" src="{{asset('img/abstract-up-down02.jpg')}}">
                                    <p class="feature-descr">Import contacts (Excel, csv et Text)</p>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="wrapper header-icon-wrap">
                                        <img class="header-icon mb-2 mb-sm-3 js-nolazy" src="{{asset('img/abstract-flash02.jpg')}}">
                                    </div>
                                    <p class="feature-descr">SMS Flash</p>
                                </div>
                            </div>
                            {{-- UNDER ITEM --}}
                        </div>
                        {{-- End Compaign Business --}}

                        <div class="col-md-6  sms-compaign mb-4">
                            <div class="icon-sms-compaign">
                                <img src="{{asset('img/people-sitting.jpg')}}" alt="">
                            </div>
                            <h6>Personnalisation de votre campagne</h6>
                            <p class="text-sms-compaign">
                                Les campagnes SMS en masse permettent une personnalisation efficace, ce qui signifie que vous pouvez 
                                adapter vos messages pour répondre aux besoins spécifiques de vos clients, 
                                renforçant ainsi l'engagement et la pertinence.
                            </p>
                          
                        </div>
                        <div class="col-md-6  sms-compaign mb-4">
                            <div class="icon-sms-compaign">
                                <img src="{{asset('img/people-cible.jpg')}}" alt="">
                            </div>

                            <h6>Ciblage précis</h6>
                            <p class="text-sms-compaign">
                                Grâce aux campagnes SMS en masse, vous pouvez cibler précisément votre public,
                                ce qui vous permet d'atteindre les bonnes personnes au bon moment, 
                                améliorant ainsi l'efficacité de vos initiatives marketing.
                            </p>
                        </div>
                        <div class="col-md-6  sms-compaign mb-4">
                            <div class="icon-sms-compaign">
                                <img src="{{asset('img/people-direct-sms.jpg')}}" alt="">
                            </div>

                            <h6>Impact direct de SMS</h6>
                            <p class="text-sms-compaign">
                                Les SMS en masse offrent un canal de communication direct et instantané avec vos clients,
                                 ce qui vous permet de transmettre rapidement des informations importantes, des offres spéciales ou des rappels.
                            </p> 
                        </div>
                        
                    </div>
                
                </div>
            </div>
        </div>
        <!-- Compaign SMS End -->

           <!-- sooooo Start -->
           <div class="container-fluid wow fadeInUp" >
            <div class="container container-sms-bulk py-5">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <div class="section-title position-relative pb-3 mb-5">
                            <h5 class="fw-bold text-title text-uppercase">Explorez nos solutions d'envoi de SMS</h5>
                            {{-- <h1 class="mb-0">Need A Free Quote? Please Feel Free to Contact Us</h1> --}}
                        </div>
                       
                        <p class="text-sms-bulk mb-4">
                            Envoyez des SMS en masse à partir de notre plateforme qui répond le mieux à vos besoins commerciaux. 
                            Nous offrons plusieurs options pour vous connecter à notre passerelle SMS en masse et démarrer vos communications.
                        </p>
                        <p style="text-align: justify;">
                            Envoyez des SMS en masse en ligne directement via notre interface web, 
                            qui regroupe toutes les fonctionnalités nécessaires pour une communication fluide avec vos clients. 
                            Intégrez votre application à Wavescom via nos APIs SMS pour élargir ses capacités en ajoutant le canal SMS.
                        </p>
                        <p style="text-align: justify;">
                            En outre, avec un taux de délivraision de 99%, le service garantit que la majorité de vos messages atteindront leur 
                            destination. En plus des fonctionnalités standard des outils d'envoi en masse, 
                            les SMS Flash s'affichent directement à l'écran du destinataire et peuvent être effacés après lecture.
                        </p>
                        
                    </div>
                    <div class="col-lg-5">
                        <div class=" rounded h-100 d-flex wow zoomIn" >
                           <img class="position-relative rounded w-100 h-100" src="{{asset('img/solution-sms-plateforme.jpg')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Quote End -->

        <div class="alert alert-info" style="text-align:center">
            <a href="{{route('contacts.index')}}" style="color:black"> 
                {{-- &nbsp;  --}}
                <span style="color: blue; display: block; margin-bottom: 20px;"> Vous aviez besoin de meilleurs itinéraires sms pour RD Congo ou Internationales ? </span>
                Notre équipe d'assistance est impatiente de vous aider à mettre en place cela. N'hésitez pas à nous contacter pour bénéficier d'un support complet pour l'intégration
            </a>
        </div>

    @endsection