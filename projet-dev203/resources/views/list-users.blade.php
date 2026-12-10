@extends('default')
@section('title', 'LIST USERS')
@section('contenu')
<br><br>
<form action={{ url ('/list-users')}} method="GET">
    <div class="search">
    <input type="text" name="search" placeholder="search" name="search">
    <button type="submit">search</button>
</form>
<br><br>
<table class="table table-striped table-dark table-hover">
    <tr>
    <td>id</td>
    <td>name</td>
    <td>email</td>
</tr>
@foreach ($users as $u)
<tr>
    <td>{{ $u->id }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->email }}</td>
</tr>

@endforeach
</table>

@endsection
