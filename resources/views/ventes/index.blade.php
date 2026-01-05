@php
    use Carbon\Carbon;
@endphp
@extends('base')
@section('titre','Historique des ventes')
@section('contenu')

    <div class="row">
        <h3>La gestion de l'historique des ventes</h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('ventes.create') }}" class="btn btn-primary me-md-2" type="button">
                Enregistrer une vente
            </a>
        </div>

        @if (Session::has("success"))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        @if (Session::has("echec"))
             <div class="alert alert-danger">
                {{ Session::get('echec') }}
            </div>
        @endif

        <table class="table table-striped table-bordered mt-3">
            <thead>
                <tr>
                    <th>Varieté</th>
                    <th>Quantité vendue en kg</th>
                    <th>Montant total</th>
                    <th>date vente</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ventes as $vente)
                    <tr>
                        <td>{{ $vente->variete }}</td>
                        <td>{{ $vente->quantite_vendue_kg }}</td>
                        <td>{{ $vente->mv }}</td>
                        <td>{{ Carbon::parse($vente->date_vente)->format('d/m/Y') }}</td>
                        <td style="display: flex;">
                            <form action="{{ route('ventes.destroy', $vente->id_vente) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    onclick="return confirm('Êtes-vous sûr de vouloir annuler la vente ?')"
                                    class="btn btn-sm btn-danger">
                                    <i class="bi bi-x-circle"></i> Annuler
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection