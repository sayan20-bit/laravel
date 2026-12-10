<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    function home()
    {
        return view('home');
    }


    function about()
    {
        return view('about');
    }
    function hello()
    {
        return view('hello');
    }

    function nom($nom)
    {
        return view('hello', compact('nom'));
    }


    function Gendernom($sexe, $nom)
    {

        if ($sexe == 'M') {
            $nom = " Mr $nom";
        } elseif ($sexe == 'H') {
            $nom = " Miss $nom";
        } else {
            $nom = " $nom";
        }

        return view('hello', compact('nom'));
    }
    function list(Request $request)
    {
        $users  = User::when($request->search  , function ($query) use ($request) {
           return $query->whereAny
           (['id','name','email'],'LIKE',
            '%' . $request->search . '%');
        })->get();
        return view('list-users', compact('users'));
    }


}
