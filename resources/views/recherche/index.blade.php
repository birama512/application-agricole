@extends('base')
@section('titre','Recherche')
@section('contenu')

    <div class="row">
        <h3>Recherche de: {{ $rech }}</h3>
        @if ((count($produits) ==0) and (count($varietes)==0))
            <div class="alert alert-warning mt-3">
                Aucun produit ou variete trouvé
            </div>
        @endif

        @if (count($produits)>0)
            <h5 class="mt-4">Produits correspondants</h5>
            <table class="table table-bordered mt-1">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produits as $produit)
                        <tr>
                            <td>{{ $produit->nom_produit }}</td>
                            <td>{{ $produit->description_produit }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if (count($varietes)>0)
            <h5 class="mt-4">Varietés correspondants</h5>
            <table class="table table-bordered mt-1">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Caracteristique</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($varietes as $variete)
                        <tr>
                            <td>{{ $variete->nom_variete }}</td>
                            <td>{{ $variete->caracteristique }}</td>
                        </tr>
                    @endforeach
                </tbody>
        </table>
        @endif
    </div>
@endsection