@php
    use Carbon\Carbon;
@endphp
@extends('base')
@section('titre','Modifier prix')
@section('contenu')
    <div class="row">
        <h3>Formulaire d'édition du prix de {{ $prix->variete }}</h3>
        @if ($errors->any())
            <ul class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form action="{{ route("prix.update", $prix->id_prix) }}" method="post">
            @csrf
            @method("PUT")
            <div class="form-floating mb-3">
                <input required value="{{ $prix->variete }}" type="text" class="form-control " id="floatingInput1" placeholder="Ex : choux vert" disabled>
                <label for="floatingInput1">Nom variete</label>
            </div>
            <div class="form-floating mb-3">
                <input required value="{{ $prix->prix_kg }}" name="prix_kg" type="text" class="form-control" id="floatingInput1" placeholder="Ex : 1345">
                <label for="floatingInput1">Prix par kg</label>
            </div>
            <div class="form-floating mb-3">
                <input  required value="{{ Carbon::parse($prix->date_application)->format('Y-m-d') }}" type="date" name="date_application" class="form-control" placeholder="Date d'application du prix" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Date d'application</label>
            </div>
            <div class="form-floating mb-3">
                <input required value="{{ $prix->nom_marche }}" name="nom_marche" type="text" class="form-control" id="floatingInput3" placeholder="Ex : Thiaroye">
                <label for="floatingInput1">Nom du marché</label>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route("prix.index") }}" class="btn btn-secondary mb-3">
                    Annuler la modification du prix
                </a>
                <button class="btn btn-warning" type="submit">
                    Enregistrer le prix
                </button>
            </div>

        </form>
    </div>
@endsection