@extends('default')
@section('title', 'PRODUCTS')
@section('contenu')
    <h1>liste de products</h1>
    <br><br>
    <form action={{ url('products') }} method="GET">
        <div class="search">
            <input type="text" name="search" placeholder="search" name="search" value=" {{ request('search') }}">
            <button type="submit">search</button>
    </form>
    <br><br>
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <br>
    <table class="table table-striped table-dark table-hover">
        <tr>
            <td>id</td>
            <td>name</td>
            <td>prix</td>
            <td>dettaile</td>
            <th>action</th>
        </tr>
        @foreach ($products as $p)
            <tr
                class="@if ($p->prix > 10000) table-warning @elseif($p->prix > 1000) table-primary @else table-danger @endif ">
                <td> {{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->prix }}</td>
                <td>
                    <a href="/product/{{ $p->id }}" class="btn btn-dark btn-sm">product dettail</a>
                </td>
                <td>
                    <a href="{{ route('product.edit', $p->id) }}" class="btn btn-dark btn-sm">Modifier</a>
                    <form action="{{ route('product.delete', $p->id) }}" method="POST">
                        @csrf
                        @method('delete')
                        <button class="btn btn-danger btn-sm">DELETE</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <br><br>
    <a href="/products/add" class="btn btn-dark btn-sm">CREAT PRODUCT</a>
@endsection
