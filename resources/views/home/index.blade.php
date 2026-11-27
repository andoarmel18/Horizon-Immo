@extends('base')

@section('titre', 'Page d\'accueil')

@section('contenu')

    <div class="grid my-5 min-vh-100" style="--bs-columns: 10; --bs-gap: 1rem;">

        {{-- Colonne gauche --}}
        <div class="border border-1 border-secondary-subtle rounded-4 p-3 bg-light sticky-side align-self-start"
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
            class="border border-1 border-secondary-subtle rounded-4 p-3 bg-light sticky-side scrollable-side align-self-start"
            style="grid-column: span 6;">
            <nav class="navbar bg-1 fg-2">
                <div class="container">
                    <a class="navbar-brand" href="#">
                        <img src="/docs/6.0/assets/brand/bootstrap-logo.svg" alt="Bootstrap" width="30" height="24">
                    </a>
                </div>
            </nav>

            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Provident, sint. Veritatis facere, corporis quia tempora sit
            accusamus asperiores nesciunt explicabo odit reiciendis laborum
            quos ullam saepe suscipit amet rem necessitatibus?
            Lorem ipsum dolor sit amet consectetur adipisicing elit.

            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Provident, sint. Veritatis facere, corporis quia tempora sit
            accusamus asperiores nesciunt explicabo odit reiciendis laborum
            quos ullam saepe suscipit amet rem necessitatibus?
            Lorem ipsum dolor sit amet consectetur adipisicing elit.

            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Provident, sint. Veritatis facere, corporis quia tempora sit
            accusamus asperiores nesciunt explicabo odit reiciendis laborum
            quos ullam saepe suscipit amet rem necessitatibus?
            Lorem ipsum dolor sit amet consectetur adipisicing elit.




        </main>

        {{-- Colonne droite --}}
        <div class="border border-1 border-secondary-subtle rounded-4 p-3 bg-light sticky-side align-self-start"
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
