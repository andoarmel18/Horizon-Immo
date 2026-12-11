<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">

    <style>
        :root {
            /* Navbar fixe : hauteur min 3,5rem + espacement de 1,75rem sous la barre */
            --sticky-side-top: 5.25rem;
        }

        .has-fixed-navbar {
            padding-top: var(--sticky-side-top);
        }

        .sticky-side {
            position: sticky;
            top: var(--sticky-side-top);
        }

        .scrollable-side {
            overflow-y: auto;
            max-height: calc(100vh - var(--sticky-side-top) - 2rem);
            max-height: calc(100dvh - var(--sticky-side-top) - 2rem);
            scrollbar-gutter: stable;
        }
    </style>

    <title>@yield('titre', 'ImmoClair')</title>
</head>

<body class="@auth has-fixed-navbar @endauth">
    <div class="container-fluid">
        {{-- Message de succès --}}
        @if (session('success'))
            <div class="alert theme-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Toutes les erreurs --}}
        @if ($errors->any())
            <div class="alert theme-danger" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (!request()->routeIs('login.page', 'register'))
            @include('components.navbar')
        @endif

        @yield('contenu')
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <img src="..." class="rounded me-2" alt="...">
                <strong class="me-auto">Bootstrap</strong>
                <small>11 mins ago</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                Hello, world! This is a toast message.
            </div>
        </div>
    </div>

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
</body>

</html>
