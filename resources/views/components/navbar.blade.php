<nav class="navbar fixed-top md:navbar-expand bg-1 rounded-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo-horizon-immo-transparent.png') }}" class="img-fluid rounded-3" alt="Maison"
                style="width: 90px; height: 50px;">
        </a>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer"
            aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <ul class="nav navbar-nav me-auto">
                    @auth


                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">
                            <i class="bi bi-chat-text"></i>
                            Message</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="bi bi-bell"></i>
                            Notification</a>
                    </li>
                    @endauth


                    <li class="nav-item">
                        @auth
                            @if (in_array(auth()->user()->role, ['vendeur', 'intermediaire']))
                                <a class="nav-link" href="{{ route('creation-offre') }}">
                                    <i class="bi bi-send"></i>
                                    Publier une offre
                                </a>

                                <a class="nav-link" href="#">
                                    <i class="bi bi-megaphone"></i>
                                    Mes offres
                                </a>

                            @elseif (auth()->user()->role === 'admin')
                                <a class="nav-link" href="#">
                                    <i class="bi bi-flag"></i>
                                    Signalements
                                </a>

                            @else
                                <a class="nav-link" href="#">
                                    <i class="bi bi-heart"></i>
                                    Mes favoris
                                </a>
                            @endif

                        @else
                            <a class="nav-link" href="#">
                                <i class="bi bi-house"></i>
                                À vendre
                            </a>

                            <a class="nav-link" href="#">
                                <i class="bi bi-key"></i>
                                À louer
                            </a>
                        @endauth
                    </li>

                </ul>
                <form class="hstack gap-4" role="search">
                    @csrf
                    <input class="form-control" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn-solid btn-icon theme-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                 @auth
                <li class="nav-item">



                    <button class="btn-solid theme-primary" type="button" data-bs-toggle="menu" aria-expanded="false">
                        <i class="bi bi-person"></i>
                        {{ auth()->user()->first_name }} {{ auth()->user()->name }}
                    </button>
                    <div class="menu">
                        <a class="menu-item" href="#">Modifier mes information</a>
                        <hr class="menu-divider">
                        <form class="menu-item" action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn-solid theme-danger">
                                <i class="bi bi-box-arrow-right"></i>
                                Se déconnecter
                            </button>
                        </form>
                    </div>

                </li>
                @else
                    <div class="gap-4">
                        <a href="{{ route('login') }}" class="btn-solid theme-info">Se connecter</a>
                        <a href="{{ route("register") }}" class="btn-solid theme-success">S'inscrire</a>
                    </div>
                @endauth



            </div>
        </dialog>
    </div>
</nav>
