<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $products = $search !== ''
            ? Product::where('name', 'like', '%' . $search . '%')->get()
            : Product::all();

        $totalProducts = Product::count();
        $totalQuantity = Product::sum('quantity');
        $totalStockValue = Product::all()->sum(fn (Product $product) => $product->price * $product->quantity);

        return view('products.index', compact(
            'products',
            'search',
            'totalProducts',
            'totalQuantity',
            'totalStockValue'
        ));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produit ajouté');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produit modifié');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produit supprimé');
    }
}
