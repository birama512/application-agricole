@extends('base')
@section('titre','Liste des varietes')
@section('contenu')
<form action="{{ route('dashboard.filtre') }}" method="get">
    <label for="">Du</label>
    <input required type="date" name="du" value="{{ request('du') }}">
    <label for="">Au</label>
    <input required type="date" name="au" value="{{ request('au') }}">
    <button type="submit" class="btn btn-primary">Filtrer</button>
</form>
<div class="row mb-4 mt-4">
    <div class="col-md-4">
        <div class="card text-center text-white shadow bg-success">
            <div class="card-body">
                <h6>Chiffre d'affaires en FCFA</h6>
                <h3>{{ $ca->total }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center text-white shadow bg-danger">
            <div class="card-body">
                <h6>Total Pertes en FCFA</h6>
                <h3>{{ $perte->per }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center text-white shadow bg-secondary">
            <div class="card-body">
                <h6>Stock Global en KG</h6>
                <h3>{{ $stockglobal->s }}</h3>
            </div>
        </div>
    </div>

</div>
<div>
    <div style="width: 500px;float:left;">
        <canvas id="diag1"></canvas>
    </div>
    <div style="width: 500px;float:right;">
        <canvas id="diag2"></canvas>
    </div>
</div>

<div>
    <div style="width: 500px;float:left;margin-top:50px;">
        <canvas id="diag3"></canvas>
    </div>
    <div style="width: 250px; height:300px;float:right;margin-top:50px;margin-right:100px">
        <canvas id="diag4"></canvas>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    window.obj={
        stocks: @json($stocks),
        noms_produits: @json($noms_produits),
        noms_mois: @json($noms_mois),
        quantites: @json($quantites),
        noms_ms: @json($noms_ms),
        montants: @json($montants),
        noms: @json($noms),
        pertes: @json($pertes)
        };
</script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endsection