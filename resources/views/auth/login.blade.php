@extends("base")
@section("titre", "Page de connexion")
@section('contenu')
    <div class="justify-content-center grid grid-cols-3 my-10">
        <div></div>
        <div class="menu show position-static" style="--bs-menu-min-width: 300px;">
            <form method="post" action="{{ route("login") }}" class="d-flex flex-column gap-3 p-3">
                @csrf
                <div>
                    <label for="exampleMenuFormEmail1" class="form-label">Adresse mail</label>
                    <input name="email" type="text" class="form-control" id="exampleMenuFormEmail1"
                        placeholder="email@example.com">
                </div>
                <div>
                    <label for="exampleMenuFormPassword1" class="form-label">Mot de passe</label>
                    <input name="password" type="password" class="form-control" id="exampleMenuFormPassword1"
                        placeholder="Password">
                </div>
                <div class="form-field">
                    <input type="checkbox" id="remember" name="remember" value="1" class="check" />
                    <label for="remember">Se souvenir de moi</label>
                </div>
                <div class="vstack gap-2 text-center">
                    <button type="submit" class="btn-solid theme-primary">Se connecter</button>
                    <a class="theme-secondary" href="{{ route('register') }}">S'inscrire</a>
                    <a class="theme-secondary" href="#">Mot de passe oublier?</a>
                </div>
            </form>
        </div>
    </div>
    </div>

@endsection
