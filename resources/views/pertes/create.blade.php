@extends('base')
@section('titre','Enregistrement une perte')
@section('contenu')
<style>
    .uper {
        margin-top: 40px;
    }
</style>
<div class="card uper">
    <div class="card-header">
      Enregistrer une perte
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

        <form method="post" action="{{ route('pertes.store') }}">
            @csrf
            <div class="form-floating mb-3">
                <select name="id_variete" class="form-select">
                <option value="">choisir une variete</option>
                @foreach ($varietes as $variete )
                    <option value="{{ $variete->id_variete }}">{{ $variete->nom_variete }}</option>
                @endforeach
                </select>
            </div>

            <div class="form-floating mb-3">
                <input  required type="date" name="date_perte" class="form-control" placeholder="Date de la perte" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Date de la perte</label>
            </div>
            <div class="form-floating mb-3">
                <input  required type="text" name="quantite_perdue_kg" class="form-control" placeholder="Quantité perdue en kg" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Quantité perdue en kg</label>
            </div>
            <div class="form-floating mb-3">
                <input  required type="text" name="cause" class="form-control" placeholder="Motif" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Motif de la perte</label>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route("pertes.index") }}" class="btn btn-secondary mb-3">
                    Annuler l'Enregistrement
                </a>
                <button class="btn btn-primary" type="submit">
                    Enregistrer la perte
                </button>
            </div>
        </form>
    </div>
</div>
@endsection