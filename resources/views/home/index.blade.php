@extends('base')

@section('titre', 'Page d\'accueil')

@section('contenu')

    <div class="grid my-5 min-vh-100" style="--bs-columns: 10; --bs-gap: 1rem;">

        {{-- Colonne gauche --}}
        <div class="p-3 bg-light sticky-side align-self-start"
            style="grid-column: span 2;">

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
        <main
            class="p-3 bg-light sticky-side scrollable-side align-self-start"
            style="grid-column: span 6;">
            {{-- <form action="" method="POST" class="position-sticky top-0" style="z-index: 1020;">
                @csrf

                <div class="grid bg-1 fg-2 rounded-4" style="--bs-columns: 12; --bs-gap: 1rem;">

                    <!-- Icône d'importation -->
                    <label for="fileInput" class="d-flex justify-content-center align-items-center"
                        style="grid-column: span 1; cursor: pointer;" title="Importer des fichiers">

                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" viewBox="0 0 16 16">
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
                    <button type="submit" class="btn-solid theme-primary" style="grid-column: span 3;">
                        Publier
                    </button>

                </div>
            </form> --}}

            <div class="card">
                <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title">Card title</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        card’s content.</p>
                </div>
                <div class="card-body flex-row gap-4">
                    <a href="#">Card link</a>
                    <a href="#">Another link</a>
                </div>
            </div>


            <div class="card my-5">
                <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title">Card title</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        card’s content.</p>
                </div>
                <div class="card-body flex-row gap-4">
                    <a href="#">Card link</a>
                    <a href="#">Another link</a>
                </div>
            </div>

            <div class="card my-5">
                <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title">Card title</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        card’s content.</p>
                </div>
                <div class="card-body flex-row gap-4">
                    <a href="#">Card link</a>
                    <a href="#">Another link</a>
                </div>
            </div>

            <div class="card my-5">
                <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h4 class="card-title">Card title</h4>
                    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                        card’s content.</p>
                </div>
                <div class="card-body flex-row gap-4">
                    <a href="#">Card link</a>
                    <a href="#">Another link</a>
                </div>
            </div>





        </main>

        {{-- Colonne droite --}}
        <div class="p-3 bg-light sticky-side align-self-start"
            style="grid-column: span 2;">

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
