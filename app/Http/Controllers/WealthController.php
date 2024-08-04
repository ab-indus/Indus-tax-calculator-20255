<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WealthController extends Controller
{
    // public function index()
    // {
    //     return view('wealth.index');
    // }

    public function create()
    {
        return view('wealth.create');
    }
}
