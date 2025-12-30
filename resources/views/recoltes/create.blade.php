@extends('base')
@section('titre','Enregistrement recolte')
@section('contenu')
<style>
    .uper {
        margin-top: 40px;
    }
</style>
<div class="card uper mx-auto" style="max-width: 700px;">
    <div class="card-header">
      Enregistrer une récolte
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

        <form method="post" action="{{ route('recoltes.store') }}">
            @csrf
            <div class="form-floating mb-3">
                <input required name="quantite_recolte_kg" type="text" class="form-control" id="floatingInput1" placeholder="Ex : 1650">
                <label for="floatingInput1">Quantité récoltée en kg</label>
            </div>

            <div class="form-floating mb-3">
                <input  required type="date" name="date_recolte" class="form-control" placeholder="Date de la recolte" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Date de la récolte</label>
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
                    Enregistrer la récolte
                </button>
                <a href="{{ route("recoltes.index") }}" class="btn btn-secondary mb-3">
                    Annuler l'enregistrement
                </a>
            </div>
        </form>
    </div>
</div>
@endsection