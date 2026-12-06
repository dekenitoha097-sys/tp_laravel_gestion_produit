@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning"><h4>Modifier un produit</h4></div>
    <div class="card-body">
        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prix</label>
                <input type="number" name="price" min="0" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Quantité</label>
                <input type="number" name="quantity" min="0" step="1" class="form-control" value="{{ old('quantity', $product->quantity) }}" required>
            </div>
            <button type="submit" class="btn btn-success">Mettre à jour</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
@endsection
