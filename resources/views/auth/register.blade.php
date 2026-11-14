@extends('base')

@section('titre', 'Page d\'inscription')

@section('contenu')

    <form method="POST" action="{{ route('user.register') }}">
        @csrf
        <div class="justify-content-center grid grid-cols-3 my-10">
            <div></div>
            <div>
                <div class="mb-3">
                    <label for="name" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="first_name" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="first_name" name="first_name"
                        value="{{ old('first_name') }}" required>
                    @error('first_name')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="mail" class="form-label">Adresse courriel</label>
                    <input type="mail" class="form-control" id="mail" name="mail" value="{{ old('mail') }}" required>
                    @error('mail')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tel" class="form-label">Numéro telephone</label>
                    <input type="text" class="form-control" id="tel" name="tel" value="{{ old('tel') }}" required>
                    @error('tel')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="type_compte" class="form-label">Type de Compte</label>
                    <select id="type_compte" name="type_compte" class="form-select form-control" size="3" aria-label="Size 3 select example">
                        <option selected value="Client">Client</option>
                        <option value="Vendeur">Vendeur</option>
                        <option value="Intermediaire">Intermediaire</option>
                    </select>
                    @error('type_compte')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Confirmer le Mot de passe</label>
                    <input type="password" class="form-control" id="password-confirm" name="password_confirmation">
                </div>


                <div class="vstack gap-2 text-center">
                    <button type="submit" class="btn-solid theme-primary">Enregistrer</button>
                    <a class="theme-secondary" href="{{ route('login') }}">Se connecter</a>
                </div>
            </div>
        </div>
    </form>
@endsection
