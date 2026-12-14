@extends('base')

@section('titre', 'Page d\'inscription')

@section('contenu')
    <form method="POST" action="{{ route('user.register') }}">
        @csrf

        <div class="container justify-content-center my-10 border rounded p-4">
            <div class="grid grid-cols-3 mt-4">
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
                    <input type="email" class="form-control" id="mail" name="mail" value="{{ old('mail') }}" required>
                    @error('mail')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tel" class="form-label">Numéro de téléphone</label>
                    <input type="text" class="form-control" id="tel" name="tel" value="{{ old('tel') }}" required>
                    @error('tel')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Type de compte</label>
                    <div class="d-flex gap-4 pt-2">
                        <div class="form-field">
                            <input class="radio" type="radio" id="vendeur" name="type_compte" value="Vendeur" {{ old('type_compte') == 'Vendeur' ? 'checked' : '' }} required>
                            <label for="vendeur">Vendeur</label>
                        </div>

                        <div class="form-field">
                            <input class="radio" type="radio" id="intermediaire" name="type_compte" value="Intermediaire" {{ old('type_compte') == 'Intermediaire' ? 'checked' : '' }}>
                            <label for="intermediaire">Intermédiaire</label>
                        </div>
                    </div>
                    @error('type_compte')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    @error('password')
                        <small class="fg-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div></div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Confirmer le mot de passe</label>
                    <input type="password" class="form-control" id="password-confirm" name="password_confirmation" required>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-3">
                <div class="mt-3">
                    <button type="submit" class="btn-solid theme-primary">Enregistrer</button>
                    <a href="{{ route('login.page') }}" class="btn-solid theme-success">Se connecter</a>
                </div>
            </div>
        </div>
    </form>
@endsection
