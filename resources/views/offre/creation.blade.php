
@extends('base')
@section('titre', 'Création d\'une offre')

@section('contenu')

    <style>
        .input-group-text {
            width: 115px;
            min-width: 110px;
            justify-content: center;
        }
    </style>

    <form action="{{ route('gerister-offer') }}" method="POST" enctype="multipart/form-data">
        @csrf


        <div class="container">

            <!-- Images -->
            <div class="input-group pt-12">
                <input type="file" class="form-control" id="images" name="images[]"  accept="image/*,video/*" multiple>
                <label class="input-group-text" for="images">
                    <i class="bi bi-images me-2"></i> Images
                </label>
            </div>

            <div class="grid grid-cols-3 mt-4">

                <!-- Titre -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Titre</span>
                    <input type="text" class="form-control" name="Titre" placeholder="Titre de l'offre">
                </div>

                <!-- Prix -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Prix</span>
                    <input type="number" class="form-control" name="prix" step="any" placeholder="Ex : 150000">
                    <span class="input-group-text">Ar</span>
                </div>

                <!-- Type de prix -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Type prix</span>
                    <select class="form-control" name="id_type_prix">
                        <option value="" selected disabled>Choisir...</option>
                        @foreach ($type_prixs as $type_prix)
                            <option value="{{ $type_prix['id'] }}">{{ $type_prix['libelle'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Type de transaction -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Transaction</span>
                    <select class="form-control" name="id_type_transaction">
                        <option value="" selected disabled>Choisir...</option>
                        @foreach ($type_transactions as $type_transaction)
                            <option value="{{ $type_transaction['id'] }}">{{ $type_transaction['libelle'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Type de bien -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Type de bien</span>
                    <select class="form-control" name="id_type_bien">
                        <option value="" selected disabled>Choisir...</option>
                        @foreach ($type_biens as $type_bien)
                            <option value="{{ $type_bien['id'] }}">{{ $type_bien['labelle'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Surface -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Surface</span>
                    <input type="number" class="form-control" name="surface" step="any" placeholder="Surface">
                    <span class="input-group-text">m²</span>
                </div>

                <!-- Nombre de pièces -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Nb pièces</span>
                    <input type="number" class="form-control" name="nb_piece" min="0">
                </div>

                <!-- Nombre de chambres -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Nb chambres</span>
                    <input type="number" class="form-control" name="nb_chamre" min="0">
                </div>

                <!-- Périodicité du loyer -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Périodicité</span>
                    <select class="form-control" name="periodicite_loyer">
                        <option value="" selected disabled>Choisir...</option>
                    </select>
                </div>

                <!-- Caution -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Caution</span>
                    <input type="number" class="form-control" name="caution" step="any" placeholder="Montant">
                    <span class="input-group-text">Ar</span>
                </div>

                <!-- Adresse -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Adresse</span>
                    <input type="text" class="form-control" name="adresse" placeholder="Adresse">
                </div>

                <!-- Ville -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Ville</span>
                    <input type="text" class="form-control" name="ville" placeholder="Ville">
                </div>

                <!-- Quartier -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Quartier</span>
                    <input type="text" class="form-control" name="quartier" placeholder="Quartier">
                </div>

                <!-- Latitude -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Latitude</span>
                    <input type="number" class="form-control" name="latitude" step="any">
                </div>

                <!-- Longitude -->
                <div class="input-group">
                    <span class="input-group-text btn-outline theme-primary">Longitude</span>
                    <input type="number" class="form-control" name="longitude" step="any">
                </div>

            </div>

            <!-- Description -->
            <div class="input-group mt-5">
                <span class="input-group-text btn-outline theme-primary">Description</span>
                <textarea class="form-control" name="Description" rows="1"></textarea>
            </div>

            <!-- Bouton de publication -->
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn-solid theme-primary">
                    <i class="bi bi-megaphone me-2"></i>
                    Publier l'offre
                </button>
            </div>

        </div>
    </form>

@endsection
