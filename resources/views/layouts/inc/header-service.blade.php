
    <!-- Navbar & Carousel Start -->
    <div class="container-header container-fluid position-fixed p-0" id="container-header">
        <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
            <a href="" class="navbar-brand p-0">
                <h1 class="m-0"><img src="{{ asset('LOGO-01.jpg') }}"></h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="{{ url('/')}}" class="nav-item nav-link ">Accueil</a>          
                    <a href="{{ route('services.index')}}" class="nav-item nav-link active" >Services</a>
                    {{-- <a href="about.html" class="nav-item nav-link">Telecom</a> --}}
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Solutions</a>
                        <div class="dropdown-menu m-0">
                           
                            <a href="{{route('solutions.index')}}" class="dropdown-item">SMS en masse (bulk SMS)</a>
                            <a href="{{route('solutions.plateforme_web')}}" class="dropdown-item">Plateforme sms</a>
                            <a href="{{route('solutions.revendeurs')}}" class="dropdown-item">Revendeur SMS</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Developpeurs</a>
                        <div class="dropdown-menu m-0">
                            <a href="{{route('developpeurs.api')}}" class="dropdown-item">API SMS</a>
                            {{-- <a href="#" class="dropdown-item">Interface web SMS</a> --}}
                            <a href="{{route('developpeurs.securite')}}" class="dropdown-item">Securité</a>
                            {{-- <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            <a href="quote.html" class="dropdown-item">Free Quote</a> --}}
                        </div>
                    </div>
                    <a href="{{route('apropos.index')}}" class="nav-item nav-link ">A propos</a>
                    <a href="{{route('contacts.index')}}" class="nav-item nav-link">Contact</a>

                    @if (Route::has('login'))
                       
                            @auth
                                <a href="{{ url('/home') }}" class="nav-item nav-link">Home</a>
                            @else
                                <a href="{{ route('login') }}" class="nav-item nav-link">Log in</a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="nav-item nav-link">Register</a>
                                @endif
                            @endauth
                    
                    @endif
                </div>
            </div>
        </nav>   
     
        
    </div>
    <!-- End Navbar & Carousel  -->