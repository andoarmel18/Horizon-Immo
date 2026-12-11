@extends('base')

@section('titre', 'Page d\'accueil')

@section('contenu')

    <div class="grid my-5 min-vh-100" style="--bs-columns: 10; --bs-gap: 1rem;">

        {{-- Colonne gauche --}}
        <div class="p-3 bg-light sticky-side align-self-start" style="grid-column: span 2;">

            <ul class="list-group">
                <li class="list-group-item active" aria-current="true">
                    An active item
                </li>
                <li class="list-group-item">A second item</li>
                <li class="list-group-item">A third item</li>
                <li class="list-group-item">A fourth item</li>
                <li class="list-group-item">And a fifth one</li>
            </ul>

        </div>

        {{-- Contenu central --}}
        <main class="p-3 bg-light sticky-side scrollable-side align-self-start" style="grid-column: span 6;">
            @guest


                <form action="" method="POST" class="position-sticky top-0 mb-5" style="z-index: 1020;">
                    @csrf

                    <div class="grid bg-1 fg-2 rounded-4" style="--bs-columns: 12; --bs-gap: 1rem;">

                        <!-- Icône d'importation -->
                        <label for="fileInput" class="d-flex justify-content-center align-items-center"
                            style="grid-column: span 1; cursor: pointer;" title="Importer des fichiers">

                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                viewBox="0 0 16 16">
                                <path
                                    d="M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293z" />
                                <path
                                    d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5zM9.5 1v3a1 1 0 0 0 1 1h3L9.5 1zM4 1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V6h-2.5a2 2 0 0 1-2-2V1z" />
                            </svg>
                        </label>
                        <input type="file" id="fileInput" name="files[]" multiple hidden>

                        <!-- Champ : 7 colonnes -->
                        <input type="text" name="content" class="form-control" id="fieldText" placeholder="Quoi de neuf ?"
                            style="grid-column: span 8;">

                        <!-- Bouton : 3 colonnes -->
                        <button type="button" class="btn-solid theme-primary" style="grid-column: span 3;"
                            commandfor="invokerDialog" command="show-modal">
                            Publier
                        </button>
                        <dialog class="dialog" id="invokerDialog" aria-labelledby="invokerDialogLabel">
                            <div class="dialog-header">
                                <h1 class="dialog-title" id="invokerDialogLabel">Invoker Commands</h1>
                                <button type="button" class="btn-close" commandfor="invokerDialog" command="close"
                                    aria-label="Close"></button>
                            </div>
                            <div class="dialog-body">
                                <p>This dialog opens with <code>command="show-modal"</code> and closes with
                                    <code>command="close"</code>. No Bootstrap JavaScript is involved.
                                </p>
                            </div>
                            <div class="dialog-footer">
                                <button type="button" class="btn-solid theme-secondary" commandfor="invokerDialog"
                                    command="close">Close</button>
                            </div>
                        </dialog>

                    </div>
                </form>
            @endguest

            @foreach ($annonces as $annonce)
                <div class="card mb-4">

                    <h4 class="card-title my-4 mx-3">
                        {{ $annonce['Titre'] }}
                        <span class="badge badge-outline theme-primary">{{ $annonce->user['name']  }}
                            {{ $annonce->user['first_name'] }}</span>
                    </h4>



                    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-autoplay="true">
                        <div class="carousel-inner rounded-5">
                            @foreach ($annonce->piece_joints as $index => $pj)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <a href="{{ route('offre.image', $pj->id) }}">
                                        <img src="{{ route('offre.image', $pj->id) }}" class="d-block w-100 rounded-5"
                                            alt="Image de l'offre" style="height: 250px; object-fit: cover;">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="0"
                                    class="active" aria-current="true" aria-label="Slide 1"></button>
                                <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="1"
                                    aria-label="Slide 2"></button>
                                <button type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide-to="2"
                                    aria-label="Slide 3"></button>
                            </div>
                            <div>
                                <button class="btn-icon btn-sm carousel-control-play-pause" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" aria-label="Pause" data-bs-pause-label="Pause"
                                    data-bs-play-label="Play">
                                    <span class="carousel-icon-pause" aria-hidden="true"></span>
                                    <span class="carousel-icon-play" aria-hidden="true"></span>
                                </button>
                                <button class="btn-icon btn-sm" type="button" data-bs-target="#carouselExampleAutoplaying"
                                    data-bs-slide="prev">
                                    <span class="carousel-icon-prev" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="btn-icon btn-sm" type="button" data-bs-target="#carouselExampleAutoplaying"
                                    data-bs-slide="next">
                                    <span class="carousel-icon-next" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="bg-secondary-subtle text-secondary-emphasis rounded-3 p-3">
                            {{ $annonce['Description'] }}
                        </div>
                    </div>
                    <div class="card-body flex-row gap-4">
                        <a class="text-decoration-none theme-danger" href="#"><i class="bi bi-heart theme-accent"></i></a>
                        <a class="text-decoration-none theme-primary" href="#"><i class="bi bi-chat-left-text"></i></a>
                        <a class="text-decoration-none theme-accent" href="#"><i class="bi bi-chat-dots"></i></a>
                    </div>
                </div>
            @endforeach





        </main>

        {{-- Colonne droite --}}
        <div class="p-3 bg-light sticky-side align-self-start" style="grid-column: span 2;">

            <ol class="list-group list-group-numbered">

                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">Subheading</div>
                        Content for list item
                    </div>
                    <span class="badge theme-primary">14</span>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">Subheading</div>
                        Content for list item
                    </div>
                    <span class="badge theme-primary">14</span>
                </li>

                <li class="list-group-item d-flex justify-content-between align-items-start">
                    <div class="ms-2 me-auto">
                        <div class="fw-bold">Subheading</div>
                        Content for list item
                    </div>
                    <span class="badge theme-primary">14</span>
                </li>

            </ol>

        </div>
    </div>



@endsection
