@extends('default')
@section('title', 'PRODUCTS')
@section('contenu')
    <h1>information product products</h1>

    <div class="p-4">
        <p>id de product : {{ $product->id }}</p>
        <p>le nom de product : {{ $product->name }}</p>
        <p>le prix de product :{{ $product->prix }}</p>

    </div>

@endsection
