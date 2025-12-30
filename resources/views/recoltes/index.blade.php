@php
    use Carbon\Carbon;
@endphp
@extends('base')
@section('titre','Liste des recoltes')
@section('contenu')

    <div class="row">
        <h3>La gestion des récoltes</h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('recoltes.create') }}" class="btn btn-primary me-md-2" type="button">
                Enregistrer une récolte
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
                    <th>Quantité en KG</th>
                    <th>Stock disponible</th>
                    <th>Date récolte</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recoltes as $recolte)
                    <tr>
                        <td>{{ $recolte->variete }}</td>
                        <td>{{ $recolte->quantite_recolte_kg}}</td>
                        <td>{{ $recolte->q }}</td>
                        <td>{{ Carbon::parse($recolte->date_recolte)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection