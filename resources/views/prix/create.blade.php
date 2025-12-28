@extends('base')
@section('titre','Ajout prix')
@section('contenu')
<style>
    .uper {
        margin-top: 40px;
    }
</style>
<div class="card uper mx-auto" style="max-width: 700px;">
    <div class="card-header">
      Ajouter un prix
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

        <form method="post" action="{{ route('prix.store') }}">
            @csrf
            <div class="form-floating mb-3">
                <input required name="prix_kg" type="text" class="form-control" id="floatingInput1" placeholder="Ex : 1650.0">
                <label for="floatingInput1">Prix par kg</label>
            </div>

            <div class="form-floating mb-3">
                <input  required type="date" name="date_application" class="form-control" placeholder="Date d'application" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Date d' application</label>
            </div>

            <div class="form-floating mb-3">
                <input  required type="text" name="nom_marche" class="form-control" placeholder="nom du marche" id="floatingInput3" style="height: 100px">
                <label for="floatingTextarea2">Nom du marche</label>
            </div>
            <div class="form-floating mb-3">
                <select name="id_variete" class="form-select">
                <option value="">choisir une variete</option>
                @foreach ($varietes as $variete )
                    <option value="{{ $variete->id_variete }}">{{ $variete->nom_variete }}</option>
                @endforeach
                </select>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button class="btn btn-primary" type="submit">
                    Ajouter le prix
                </button>
                <a href="{{ route("prix.index") }}" class="btn btn-secondary mb-3">
                    Annuler l'ajout
                </a>
                
            </div>
        </form>
    </div>
</div>
@endsection