@extends('base')
@section('titre','Modifier produit')
@section('contenu')
    <div class="row">
        <h3>Formulaire d'édition du produit {{ $produit->nom_produit }}</h3>
        @if ($errors->any())
            <ul class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form action="{{ route("produits.update", $produit->id_produit) }}" method="post">
            @csrf
            @method("PUT")
            <div class="form-floating mb-3">
                <input required value="{{ $produit->nom_produit }}" name="nom_produit" type="text" class="form-control" id="floatingInput1" placeholder="Ex : carotte">
                <label for="floatingInput1">Nom du produit</label>
            </div>
            <div class="form-floating mb-3">
                <input  required value="{{ $produit->description_produit }}" type="text" name="description_produit" class="form-control" placeholder="Description du produit" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Description de la filière</label>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-warning" type="submit">
                    Enregistrer le produit
                </button>
                <a href="{{ route("produits.index") }}" class="btn btn-secondary mb-3">
                    Annuler la modification du produit
                </a>
            </div>

        </form>
    </div>
@endsection