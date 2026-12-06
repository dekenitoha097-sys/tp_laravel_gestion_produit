@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des produits</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">Ajouter un produit</a>
</div>

<form action="{{ route('products.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-sm-8 col-md-6">
        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Rechercher par nom">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Rechercher</button>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Effacer</a>
    </div>
</form>

<div class="row mb-3">
    <div class="col-md-4"><div class="card text-center"><div class="card-body"><strong>Nombre total :</strong> {{ $totalProducts }}</div></div></div>
    <div class="col-md-4"><div class="card text-center"><div class="card-body"><strong>Quantité totale :</strong> {{ $totalQuantity }}</div></div></div>
    <div class="col-md-4"><div class="card text-center"><div class="card-body"><strong>Valeur du stock :</strong> {{ number_format($totalStockValue, 2, '.', ' ') }} DH</div></div></div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Quantité</th><th>État du stock</th><th>Actions</th></tr>
    </thead>
    <tbody>
    @forelse($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }} DH</td>
            <td>{{ $product->quantity }}</td>
            <td>
                @if($product->quantity == 0)
                    <span class="badge bg-danger">Rupture de stock</span>
                @elseif($product->quantity <= 5)
                    <span class="badge bg-warning text-dark">Stock faible</span>
                @else
                    <span class="badge bg-success">Disponible</span>
                @endif
            </td>
            <td>
                <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm">Voir</a>
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center">Aucun produit disponible</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
