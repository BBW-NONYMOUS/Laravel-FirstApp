<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usercotroller extends Controller
{
    public function index()
    {
        return view('welcome');
    }
}
