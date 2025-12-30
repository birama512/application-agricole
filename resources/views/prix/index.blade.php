@php
    use Carbon\Carbon;
@endphp
@extends('base')
@section('titre','Prix des marchés')
@section('contenu')

    <div class="row">
        <h3>La gestion des prix des varietés</h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="{{ route('prix.create') }}" class="btn btn-primary me-md-2" type="button">
                Ajouter un prix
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
                    <th>Prix par Kg</th>
                    <th>Date d'application</th>
                    <th>Nom marché</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prix as $p)
                    <tr>
                        <td>{{ $p->nom_variete}}</td>
                        <td>{{ $p->prix_kg }}</td>
                        <td>{{Carbon::parse($p->date_application)->format('d/m/Y') }}</td>
                        <td>{{ $p->nom_marche}}</td>
                        <td style="display: flex;">
                            <a href="{{ route('prix.edit', $p->id_prix) }}" class="btn btn-sm btn-warning" style="margin-right: 5px;">Modifier</a>

                            <form action="{{ route('prix.destroy', $p->id_prix) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    onclick="return confirm('Êtes-vous sûr de la suppression ?')"
                                    class="btn btn-sm btn-danger">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection