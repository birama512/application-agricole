@extends('base')
@section('titre','Liste des varietes')
@section('contenu')

    <div class="row">
        <h3>La gestion des varietes de {{ $produit->nom_produit }}</h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('varietes.create')}}" class="btn btn-primary me-md-2" type="button">
                Ajouter une variete
            </a>
        </div>

        @if (Session::has("success"))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif

        <table class="table table-striped table-bordered mt-3">
            <thead>
                <tr>
                    <th>Nom Varieté</th>
                    <th>Caracteristique</th>
                    <th>Stock disponible</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($varietes as $variete)
                    <tr>
                        <td>{{ $variete->nom_variete }}</td>
                        <td>{{ $variete->caracteristique }}</td>
                        <td>{{ $variete->st }}</td>
                        <td style="display: flex;">
                            <a href="{{ route('varietes.edit', $variete->id_variete) }}" class="btn btn-sm btn-warning" style="margin-right: 5px;"><i class="bi bi-pencil-square"></i></a>

                            <form action="{{ route('varietes.destroy',  $variete->id_variete) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    onclick="return confirm('Êtes-vous sûr de la suppression ?')"
                                    class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
            <a href="{{ route('produits.index') }}" class="btn btn-primary me-md-2" type="button">
                Retour aux produits
            </a>
        </div>
    </div>
@endsection