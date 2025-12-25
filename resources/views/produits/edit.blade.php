<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Modifier le produit</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif 

    <form method="POST" action="{{ route('produits.update', $produit->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom du produit</label>
            <input
                type="text"
                name="nom_produit"
                class="form-control"
                value="{{ old('nom_produit', $produit->nom_produit) }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Description du produit</label>
            <textarea
                name="description_produit"
                class="form-control"
                rows="4"
                required
            >{{ old('description_produit', $produit->description_produit) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Mettre à jour
            </button>

            <a href="{{ route('produits.index') }}" class="btn btn-secondary">
                Annuler
            </a>
        </div>
    </form>
</div>

</body>
</html>
