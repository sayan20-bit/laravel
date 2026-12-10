@extends('default')
@section('title', 'hello')
@section('contenu')

    @isset($nom)
        <h1>hello {{ $nom }}</h1>
    @else
        <h1>hello</h1>
    @endisset

@endsection
