@extends('base')
@section('titre','Ajout d\'une variété de produit')
@section('contenu')
<style>
    .uper {
        margin-top: 40px;
    }
</style>
<div class="card uper">
    <div class="card-header">
      Ajouter une variété de produit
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

        <form method="post" action="{{ route('varietes.store') }}">
            @csrf
            <div class="form-floating mb-3">
                <input required name="nom_variete" type="text" class="form-control" id="floatingInput1" placeholder="Ex : carotte vert">
                <label for="floatingInput1">Nom de la variété</label>
            </div>

            <div class="form-floating mb-3">
                <input  required type="text" name="caracteristique" class="form-control" placeholder="Caracteristique de la variété" id="floatingInput2" style="height: 100px">
                <label for="floatingTextarea2">Caracteristique de la variété</label>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route("varietes.index") }}" class="btn btn-secondary mb-3">
                    Annuler l'ajout
                </a>
                <button class="btn btn-primary" type="submit">
                    Ajouter la variété
                </button>
            </div>
        </form>
    </div>
</div>
@endsection