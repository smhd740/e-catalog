<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FirstController extends Controller
{
    public function index()
    {
        return 'welcome';
    }

    public function about($id, $name)
    {
        // return 'the id is ' .$id . ' and the name is ' .$name;
        return view('about', compact('id', 'name'));
    }
}
