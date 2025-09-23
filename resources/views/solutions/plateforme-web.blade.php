@extends('layouts.frontend-solution')
    @section('content')
        
        {{-- HEAD plateforme start --}}

        <div class="head-plateforme">
            <div class="head-plateforme-under">
                <h2>Plateforme SMS wavescom</h2>
                <h4>
                    Boostez votre communication avec notre plateforme SMS. Envoyez des messages en toute simplicité et 
                    atteignez votre public instantanément.
                </h4>
            </div>
        </div>
        {{-- End HEAD plateforme  --}}

        
        {{-- BIG TITLE start --}}
        <div class="big-title">
            <h1>Fonctionnalités  de la plateforme</h1>
        </div>
        {{-- BIG TITLE End--}}
     
        
        {{-- Fonctionnement PLATEFORME start --}}
      
        <div class="container-fluid wow " >
            <div class="container container-sms-bulk ">
                <div class="row g-5">
                    <div class="developpeur-api-sms ">
                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/wavescom-sms-inter.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Interface conviviale </h5>
                            <p class="text-sms">
                                Une interface intuitive et conviviale qui permet une gestion facile et efficace de l'envoi et de la 
                                réception de SMS, offrant une expérience utilisateur optimale.
                            </p>

                        </div>

                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/personnalisation-system-illustrator.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Personnalisation avancée </h5>
                            <p class="text-sms">
                                Des fonctionnalités avancées de personnalisation permettant d'adapter les messages SMS en fonction des 
                                besoins spécifiques de chaque client, offrant ainsi une communication plus ciblée et pertinente.
                            </p>
                        
                        </div>
                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/marketing-automation-illustrator.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Automatisation des campagnes </h5>
                            <p class="text-sms">
                                La possibilité de mettre en place des campagnes de SMS automatisées, avec des fonctionnalités de
                                 programmation et de déclenchement basées sur des événements spécifiques, pour une communication 
                                 efficace et opportune.
                            </p>
                        
                        </div>
                        <div class="atout-api-sms ">
                            <div class="icon-sms">
                                <img src="{{asset('img/rapport-detaille-illustrator.jpg')}}" alt="">
                                {{-- <i class="bi bi-book"></i> --}}
                            </div>
                            <h5>Rapports détaillés et analyses</h5>
                            <p class="text-sms">
                                Des outils de suivi et de reporting complets, offrant des rapports détaillés sur les performances
                                 de vos trafic SMS, ainsi que des analyses pour optimiser les stratégies de communication.
                            </p>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Fonctionnement PLATEFORME END --}}

        {{-- OTHERS FONCTIONNEMENT start --}}
            <div class="container-others">
                <h3 class="text-title">Optimisez Votre Expérience : Contrôle, Accès, Gestion et Sécurité sur Notre Plateforme SMS!</h3>
                <div class="others-under">
                    <div class="others-item">
                        <h2>Module Utilisateur</h2>
                        <p>Tableau de bord : Affiche les informations sur le trafic SMS envoyé, les statistiques de livraison, etc.</p>
                        <p>Composer des SMS, gérer l'ID de l'expéditeur, gérer les modèles, gérer les groupes, importer/exporter des contacts, générer des rapports, gérer le profil et les paramètres.</p>
                    </div>

                    <div class="others-item">
                        <h2>Documentation du Panneau Utilisateur</h2>
                        <p>Contient des informations détaillées sur l'utilisation de la plateforme et des fonctionnalités disponibles.</p>
                        {{-- <p>Composer des SMS, gérer l'ID de l'expéditeur, gérer les modèles, gérer les groupes, importer/exporter des contacts, générer des rapports, gérer le profil et les paramètres.</p> --}}
                    </div>

                    <div class="others-item">
                        <h2>API Développeur</h2>
                        <p>Documents API : Instructions sur l'utilisation et l'intégration de l'API d'application</p>
                        <p>Swagger : Outil d'API REST pour tester, intégrer et activer la fonctionnalité SMS dans des applications tierces.</p>
                    </div>

                    <div class="others-item">
                        <h2>Barre d'Application</h2>
                        <p>Mon plan tarifaire, Ma transaction, Webhooks, E-mails de notification : Options pour visualiser les prix, les transactions, etc.</p>
                     
                    </div>

                </div>

                <div class="summary">
                    <div class="asset">
                        <p><i class="bi bi-bar-chart-line"></i>Notre plateforme offre un tableau de bord intuitif pour surveiller le trafic SMS envoyé et les taux de livraison.</p>

                        <p> <i class="bi bi-book"></i> Accédez à notre documentation complète pour tirer le meilleur parti de nos fonctionnalités et intégrations API.</p>

                        <p><i class="bi bi-gear"></i> Gérez facilement votre profil, vos contacts et vos campagnes SMS grâce à notre interface conviviale.</p>

                        <p><i class="bi bi-shield-lock"></i> Sécurisez votre compte en changeant régulièrement votre mot de passe pour une protection renforcée.</p>
                    </div>
                </div>
            </div>
        {{-- OTHERS FONCTIONNEMENT End --}}

        {{--  --}}
        <div class="guide-platform">
        <h4>Notre plateforme de communication omnicanale est conçue pour être utilisée aussi bien par les développeurs que par les utilisateurs métier/revendeurs</h4>
            {{-- start --}}
            <div class="content-wrapper">
                <div class="accordion">
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <h4>Caractères d’un SMS  </h4>
                            <button class="accordion-toggle">+</button>
                        </div>
                        <div class="accordion-content">
                            <p>
                                Dans la norme GSM internationale, un SMS compte 160 caractères y compris les espaces et
                                 les ponctuations.  Si le message dépasse les 160 caractères, les SMS sont automatiquement 
                                 concaténés (liés entre eux pour que l’utilisateur final n’en reçoive qu’un sur son téléphone) 
                                 jusqu’à 5 SMS concaténés. 
                            </p>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                            <h4>Le compteur de caractère </h4>
                            <button class="accordion-toggle">+</button>
                        </div>
                        <div class="accordion-content">
                            <p>La plateforme vous indique le nombre de caractères utilisés et restants.</p>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <div class="accordion-header">
                        <h4>Caractère du nom de l'expéditeur </h4>
                        <button class="accordion-toggle">+</button>
                        </div>
                        <div class="accordion-content">
                        <p>Le nom de l'expéditeur peut contenir jusqu'à 11 caractères alphanumériques (Pas de caractère spécial autorisé). Il faut noter que ces SMS ne peuvent être répondu.</p>
                        </div>
                    </div>
                  <div class="accordion-item">
                    <div class="accordion-header">
                      <h4>Format de numéros </h4>
                      <button class="accordion-toggle">+</button>
                    </div>
                    <div class="accordion-content">
                      <p>Les numéros de téléphone doivent être précédés du code pays sans + ni 00 et les numéros sont séparés par une virgule si c'est mis en format texte ; mais il peut aussi être pris sur une feuille Excel.</p>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <div class="accordion-header">
                      <h4>Nettoyage des doublons </h4>
                      <button class="accordion-toggle">+</button>
                    </div>
                    <div class="accordion-content">
                      <p>Si les numéros de téléphone chargés sur la plateforme ont des doublons, un nettoyage de la base est fait automatiquement retirant les doublons afin d'avoir le nombre de SMS correct.</p>
                    </div>
                  </div>
                </div>
              </div>
              
            {{-- End --}}
            <div class="platform-text">
             
                <div class="text-item">
                    <h4>Validité de SMS</h4>
                    <p>le sms a une validité qui peut aller jusqu’à 2 ans ou nos sms n’ont pas de date de péremption ou de validité.</p>
                </div>
                
                <div class="text-item">
                    <h4>Planification d’envoi</h4>
                    <p>Une campagne SMS peut être planifiée au jour et à l'heure d'envoi.</p>
                </div>
                <div class="text-item">
                    <h4>SMS Flash</h4>
                    <p>Le SMS Flash est un type de message court qui s'affiche automatiquement sur l'écran du téléphone portable du destinataire, sans qu'il ait besoin de l'ouvrir.</p>
                </div>
                
                
                
            </div>
        </div>
        {{--  --}}
        <div class="alert alert-info-api" style="text-align:center">
            <a href="{{route('contacts.index')}}" style="color:#48CF15"> 
                {{-- &nbsp;  --}}
                <span style="color: white; display: block; margin-bottom: 20px;"> Vous aviez besoin de meilleurs itinéraires sms pour RD Congo ou Internationales ? </span>
                Notre équipe d'assistance est impatiente de vous aider à mettre en place cela. N'hésitez pas à nous contacter pour bénéficier d'un support complet pour l'intégration
            </a>
        </div>
        <script>
            // document.querySelectorAll('.accordion-toggle').forEach(toggle => {
            // toggle.addEventListener('click', () => {
            //     toggle.classList.toggle('-');
            //     toggle.classList.toggle('+');
            //     toggle.parentElement.nextElementSibling.classList.toggle('show');
            // });
            // });

        </script>
    @endsection

<!-- js wavescom -->
<script src="{{asset('js/solutions/plateforme-web.js')}}"></script>