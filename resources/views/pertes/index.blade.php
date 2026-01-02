@php
    use Carbon\Carbon;
@endphp
@extends('base')
@section('titre','Historique des pertes')
@section('contenu')

    <div class="row">
        <h3>La gestion de l'historique des pertes</h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('pertes.create') }}" class="btn btn-primary me-md-2" type="button">
                Enregistrer une perte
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
                    <th>Varieté</th>
                    <th>Quantité perdue en kg</th>
                    <th>date perte</th>
                    <th>Montant estimé</th>
                    <th>Motif</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pertes as $perte)
                    <tr>
                        <td>{{ $perte->variete }}</td>
                        <td>{{ $perte->quantite_perdue_kg }}</td>
                        <td>{{ Carbon::parse($perte->date_perte)->format('d/m/Y') }}</td>
                        <td>{{ $perte->mont_perte }}</td>
                        <td>{{ $perte->cause }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection