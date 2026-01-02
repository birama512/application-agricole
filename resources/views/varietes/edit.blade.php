@extends('base')
@section('titre','Modifier une variété de produit')
@section('contenu')
    <div class="row">
        <h3>Formulaire d'edition de variete {{ $variete->nom_variete }}</h3>
        @if ($errors->any())
            <ul class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form action="{{ route("varietes.update", $variete->id_variete) }}" method="post">
            @csrf
            @method("PUT")
            <div class="form-floating mb-3">
                <input required value="{{ $variete->nom_variete }}" name="nom_variete" type="text" class="form-control" id="floatingInput1" placeholder="Ex : carotte vert">
                <label for="floatingInput1">Nom de la variété</label>
            </div>
            <div class="form-floating mb-3">
                <input  required value="{{ $variete->caracteristique }}" type="text" name="caracteristique" class="form-control" placeholder="Caracteristique de la variété" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Caracteristique de la variété</label>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-warning" type="submit">
                    Enregistrer la modification
                </button>
                <a href="{{ route('liste_varietes',$variete->id_produit) }}" class="btn btn-secondary mb-3">
                    Annuler la modification
                </a>
            </div>

        </form>
    </div>
@endsection