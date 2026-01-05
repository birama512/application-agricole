@extends('base')
@section('titre','Liste des produits')
@section('contenu')

    <div class="row">
        <h3>La gestion des produits</h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('produits.create') }}" class="btn btn-primary me-md-2" type="button">
                Ajouter un produit
            </a>
            <a href="{{ route('varietes.create') }}" class="btn btn-primary me-md-2" type="button">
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
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Stock global</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produits as $produit)
                    <tr>
                        <td>{{ $produit->nom_produit }}</td>
                        <td>{{ $produit->description_produit }}</td>
                        <td>{{ $produit->s }}</td>
                        <td style="display: flex;">
                            <a href="{{ route('liste_varietes',$produit->id_produit) }}" class="btn btn-sm btn-primary" style="margin-right: 5px;"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('produits.edit', $produit->id_produit) }}" class="btn btn-sm btn-warning" style="margin-right: 5px;"><i class="bi bi-pencil-square"></i></a>

                            <form action="{{ route('produits.destroy', $produit->id_produit) }}" method="post">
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
    </div>
@endsection