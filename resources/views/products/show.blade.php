@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-info text-white"><h4>Détails du produit</h4></div>
    <div class="card-body">
        <p><strong>ID :</strong> {{ $product->id }}</p>
        <p><strong>Nom :</strong> {{ $product->name }}</p>
        <p><strong>Prix :</strong> {{ $product->price }} DH</p>
        <p><strong>Quantité :</strong> {{ $product->quantity }}</p>
        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection
