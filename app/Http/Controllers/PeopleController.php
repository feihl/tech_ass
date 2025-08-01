<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function index()
    {
        return view('app');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);

        Person::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ]);

        return redirect('/');
    }

    public function apiIndex()
    {
        return response()->json(Person::all());
    }
}