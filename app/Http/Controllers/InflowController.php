<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InflowController extends Controller
{
    public function create(){
        return view('inflow.create');
    }
}
