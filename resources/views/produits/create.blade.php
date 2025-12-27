@extends('base')
@section('titre','Ajout produit')
@section('contenu')
<style>
    .uper {
        margin-top: 40px;
    }
</style>
<div class="card uper">
    <div class="card-header">
      Ajouter un produit
    </div>
    <div class="card-body">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div><br />

        @endif

        <form method="post" action="{{ route('produits.store') }}">
            @csrf
            <div class="form-floating mb-3">
                <input required name="nom_produit" type="text" class="form-control" id="floatingInput1" placeholder="Ex : carotte">
                <label for="floatingInput1">Nom du produit</label>
            </div>

            <div class="form-floating mb-3">
                <input  required type="text" name="description_produit" class="form-control" placeholder="Description du produit" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Description de la filière</label>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route("produits.index") }}" class="btn btn-secondary mb-3">
                    Annuler l'ajout
                </a>
                <button class="btn btn-primary" type="submit">
                    Ajouter le produit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection