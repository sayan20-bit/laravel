<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    function products(Request $request)
    {
        $products = Products::when($request->search, function ($query) use ($request) {
           return $query->whereAny
           (['id','name','prix'],'=',
            $request->search);
        })->get();
        // dd($prds);
        return view('products.liste', compact('products'));
    }

    function product($id)
    {
        $product = Products::findOrFail($id);

        return view('products.product', compact('product'));
    }

    public function store(Request $request)
    {
        Products::create([
            'name' => $request->name,
            'prix' => $request->prix,
        ]);

        return redirect()->route('products');
    }
    public function add()
    {
        return view('products.add');
    }
  public function edit($id)
{
    $product = Products::findOrFail($id);
    return view('products.edit', compact('product'));
}

public function modifier(Request $request, $id)
{
    $product = Products::findOrFail($id);
    $product->update([
        'name' => $request->name,
        'prix'  => $request->prix,
    ]);

    return redirect()->route('products')->with('success', 'Produit modifier avec succès');
}
public function delete($id)
{
    $product = Products::findOrFail($id);

    $product->delete();

    return redirect()->back()->with('success', 'Produit supprimé avec succès');
}
}
